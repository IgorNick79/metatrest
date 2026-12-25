<?php
// Read-only project import preview. Intentionally has no write mode.
if (PHP_SAPI !== 'cli') exit(1);
if (isset($argv[1]) && $argv[1] !== '--dry-run') exit('Only --dry-run is supported.');
$root = dirname(__DIR__);
define('MODX_BASE_PATH', $root.'/public/');
define('MODX_BASE_URL', '/');
define('MODX_SITE_URL', 'http://metatrest.local/');
require MODX_BASE_PATH.'manager/includes/config.inc.php';
$db = new mysqli($database_server, $database_user, $database_password, trim($dbase, '`'));
$db->set_charset('utf8mb4');
$db->query('START TRANSACTION READ ONLY');
try {
    $input = json_decode(file_get_contents($root.'/imports/projects.json'), true, 512, JSON_THROW_ON_ERROR);
    $resources = $db->query("SELECT id,pagetitle,alias,parent,template,menuindex,deleted FROM {$table_prefix}site_content")->fetch_all(MYSQLI_ASSOC);
    $resolve = static function ($alias) use ($resources) {
        $matches = array_values(array_filter($resources, static fn($r) => $r['alias'] === $alias));
        if (count($matches) > 1) throw new RuntimeException('Ambiguous alias: '.$alias);
        return $matches[0] ?? null;
    };
    $parent = $resolve('all-projects');
    if (!$parent) throw new RuntimeException('Missing parent alias all-projects');
    $tvs = $db->query("SELECT id,name FROM {$table_prefix}site_tmplvars")->fetch_all(MYSQLI_ASSOC);
    $tvIds = array_column($tvs, 'id', 'name');
    $plan = ['mode'=>'dry-run', 'database_written'=>false, 'projects'=>[], 'warnings'=>[
        'PDF contains 6 unique projects, not 7–8.',
        'Cover selection needs approval; first extracted photo proposed.',
        'Gallery uses SimpleGallery: schema mapping required before write implementation.',
        'Existing resources outside all-projects must not be restored or moved automatically.'
    ]];
    foreach ($input['projects'] as $index => $p) {
        $existing = $resolve($p['match_alias']);
        $warnings = $p['warnings'];
        $active = $existing && !$existing['deleted'] && (int)$existing['parent'] === (int)$parent['id'];
        $action = $existing ? ($active ? 'UPDATE' : 'REVIEW_EXISTING_OUTSIDE_CONTAINER') : ($index < 3 ? 'BLOCKED_MAPPING' : 'CREATE_DRAFT');
        $changes = ['menuindex'=>['before'=>$existing['menuindex']??null, 'after'=>$p['menuindex']]];
        foreach (['project_start_date'=>$p['start_month'], 'project_end_date'=>$p['end_month'], 'object_image'=>$p['cover'], 'object_large_image'=>$p['cover']] as $name=>$after) {
            $before = null;
            if (!isset($tvIds[$name])) $warnings[] = 'Missing TV: '.$name;
            elseif ($existing) {
                $q = $db->prepare("SELECT value FROM {$table_prefix}site_tmplvar_contentvalues WHERE contentid=? AND tmplvarid=?");
                $id = (int)$existing['id']; $tv = (int)$tvIds[$name];
                $q->bind_param('ii', $id, $tv); $q->execute();
                $before = $q->get_result()->fetch_assoc()['value'] ?? null;
            }
            $changes[$name] = ['before'=>$before, 'after'=>$after];
        }
        foreach ($p['gallery'] as $photo) if (!is_file(MODX_BASE_PATH.ltrim($photo,'/'))) $warnings[] = 'Missing file: '.$photo;
        $plan['projects'][] = ['key'=>$p['key'], 'title'=>$p['title'], 'action'=>$action, 'matched_local_resource'=>$existing, 'changes'=>$changes, 'preserve_existing_texts'=>(bool)$existing, 'gallery'=>$p['gallery'], 'source_pages'=>$p['source_pages'], 'warnings'=>$warnings];
    }
    echo json_encode($plan, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)."\n";
} finally {
    $db->rollback();
}
