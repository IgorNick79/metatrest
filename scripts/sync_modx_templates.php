<?php
// CLI only: import current static previews, or export template elements to files.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
$root = dirname(__DIR__);
define('MODX_BASE_PATH', $root . '/public/');
define('MODX_BASE_URL', '/');
define('MODX_SITE_URL', 'http://metatrest.local/');
require MODX_BASE_PATH . 'manager/includes/config.inc.php';
$db = new mysqli($database_server, $database_user, $database_password, trim($dbase, '`'));
$db->set_charset('utf8mb4');
$pages = ['index'=>['home','Главная',1], 'projects'=>['projects','Проекты',2], 'services'=>['services','Услуги',3], 'construction'=>['construction','Строительство',0], 'warehouse'=>['warehouse','Склад',0], 'project'=>['project','Проект',0], 'service'=>['service','Услуга',0], 'contacts'=>['contacts','Контакты',0], 'tenders'=>['tenders','Тендеры',0]];
$mode = $argv[1] ?? 'export';
if (!in_array($mode, ['import','export'], true)) exit("Usage: php scripts/sync_modx_templates.php [import|export]\n");
$t = $table_prefix . 'site_templates'; $c = $table_prefix . 'site_content';
if ($mode === 'import') {
    $backup = $root . '/backups/templates-' . date('Ymd-His');
    mkdir($backup, 0777, true);
    foreach (['site_templates','site_content'] as $table) {
        file_put_contents($backup . '/' . $table . '.json', json_encode($db->query('SELECT * FROM '.$table_prefix.$table)->fetch_all(MYSQLI_ASSOC), JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR));
    }
    $ids = [];
    foreach ($pages as $slug => [$file,$title,$id]) {
        if (!$id) {
            $q=$db->prepare("SELECT id FROM $c WHERE alias=? AND parent=0 LIMIT 1"); $q->bind_param('s',$slug); $q->execute(); $id=(int)($q->get_result()->fetch_assoc()['id']??0);
        }
        if (!$id) {
            $q=$db->prepare("INSERT INTO $c (pagetitle,alias,published,parent,template,createdon,editedon) VALUES (?,?,1,0,0,UNIX_TIMESTAMP(),UNIX_TIMESTAMP())"); $q->bind_param('ss',$title,$slug); $q->execute(); $id=$db->insert_id;
        }
        $ids[$slug]=$id;
    }
    foreach ($pages as $slug => [$file,$title,$unused]) {
        $html=file_get_contents(MODX_BASE_PATH . $slug . '.html');
        $html=preg_replace('~(?<=["\'\(])(?:\./)?assets/~','/assets/',$html);
        foreach ($ids as $other=>$id) $html=str_replace($other.'.html','[~'.$id.'~]',$html);
        $html=str_replace('href="./"','href="[~1~]"',$html);
        $q=$db->prepare("SELECT id FROM $t WHERE templatename=? LIMIT 1"); $q->bind_param('s',$title); $q->execute(); $tid=(int)($q->get_result()->fetch_assoc()['id']??0);
        if ($tid) { $q=$db->prepare("UPDATE $t SET content=? WHERE id=?"); $q->bind_param('si',$html,$tid); }
        else { $q=$db->prepare("INSERT INTO $t (templatename,content) VALUES (?,?)"); $q->bind_param('ss',$title,$html); }
        $q->execute(); if (!$tid) $tid=$db->insert_id;
        $id=$ids[$slug]; $q=$db->prepare("UPDATE $c SET template=?,editedon=UNIX_TIMESTAMP() WHERE id=?"); $q->bind_param('ii',$tid,$id); $q->execute();
        echo "$slug: resource $id, template $tid\n";
    }
    // Invalidate generated document caches only; preserve configuration and plugins.
    foreach (glob(MODX_BASE_PATH.'assets/cache/docid_*') as $cache) if (is_file($cache)) unlink($cache);
}
foreach ($pages as $slug => [$file,$title,$id]) {
    $q=$db->prepare("SELECT content FROM $t WHERE templatename=? LIMIT 1"); $q->bind_param('s',$title); $q->execute(); $row=$q->get_result()->fetch_assoc();
    if ($row) { file_put_contents($root.'/cms-src/templates/'.$file.'.tpl',$row['content']); echo "Exported $file.tpl\n"; }
}
