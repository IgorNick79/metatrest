<?php
// Portable content import: aliases and TV names are resolved on each server.
if (PHP_SAPI !== 'cli') exit(1);
$apply = in_array('--apply', $argv, true);
foreach (array_slice($argv, 1) as $arg) if (!in_array($arg, ['--apply','--dry-run'], true)) throw new RuntimeException('Unknown option');
$root = dirname(__DIR__);
define('MODX_BASE_PATH', $root.'/public/');
define('MODX_BASE_URL', '/');
define('MODX_SITE_URL', 'http://localhost/');
require MODX_BASE_PATH.'manager/includes/config.inc.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli($database_server, $database_user, $database_password, trim($dbase, '`'));
$db->set_charset('utf8mb4');
$input = json_decode(file_get_contents($root.'/imports/projects.json'), true, 512, JSON_THROW_ON_ERROR);
$rows = $db->query("SELECT * FROM {$table_prefix}site_content")->fetch_all(MYSQLI_ASSOC);
$resolve = static function ($alias) use ($rows) {
    $found = array_values(array_filter($rows, static fn($r) => $r['alias'] === $alias));
    if (count($found)>1) throw new RuntimeException('Ambiguous alias: '.$alias);
    return $found[0] ?? null;
};
$parent = $resolve('all-projects');
$reference = $resolve('hyundai-via-rus');
if (!$parent || !$reference) throw new RuntimeException('Missing all-projects or hyundai-via-rus alias; explicit mapping required');
$tvIds = array_column($db->query("SELECT id,name FROM {$table_prefix}site_tmplvars")->fetch_all(MYSQLI_ASSOC), 'id', 'name');
foreach (['project_start_date','project_end_date','project_period','object_image','object_large_image','project_location'] as $name) if (!isset($tvIds[$name])) throw new RuntimeException('Missing TV: '.$name);
$db->query("SELECT sg_id,sg_rid,sg_image,sg_index FROM {$table_prefix}sg_images LIMIT 0");
$plan=[]; $seen=[];
foreach ($input['projects'] as $i=>$p) {
    if (!preg_match('/^[a-z0-9-]+$/D', $p['key']) || isset($seen[$p['key']])) throw new RuntimeException('Invalid or duplicate key');
    $seen[$p['key']]=true;
    foreach (array_merge([$p['cover']],$p['gallery']) as $path) {
        if (!preg_match('~^/assets/images/projects/[a-z0-9/_.-]+$~D',$path) || str_contains($path,'..') || !is_file(MODX_BASE_PATH.ltrim($path,'/'))) throw new RuntimeException('Missing or unsafe image: '.$path);
    }
    foreach ([$p['start_month'],$p['end_month']] as $month) if ($month!==null && !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/D',$month)) throw new RuntimeException('Invalid month');
    $existing=$resolve($p['match_alias']);
    if ($i<3 && !$existing) throw new RuntimeException('Primary project mapping missing: '.$p['key']);
    if ($existing && $existing['alias']===$parent['alias']) throw new RuntimeException('Invalid match');
    $plan[]=['key'=>$p['key'],'id'=>$existing['id']??null,'action'=>$existing?'UPDATE':'CREATE','menuindex'=>$p['menuindex'],'photos'=>count($p['gallery']),'move_to_project_container'=>$existing && (int)$existing['parent']!==(int)$parent['id'],'preserve_texts'=>(bool)$existing];
}
if (!$apply) { echo json_encode(['mode'=>'dry-run','plan'=>$plan],JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE)."\n"; exit; }
// Full snapshots also cover nontransactional Evolution tables.
$backup=$root.'/backups/projects-import-'.date('Ymd-His').'-'.bin2hex(random_bytes(3));
if (!mkdir($backup,0777,true)) throw new RuntimeException('Cannot create backup');
foreach (['site_content','site_tmplvar_contentvalues','site_tmplvar_templates','sg_images'] as $table) {
    $json=json_encode($db->query("SELECT * FROM {$table_prefix}$table")->fetch_all(MYSQLI_ASSOC),JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
    if (file_put_contents($backup.'/'.$table.'.json',$json)===false) throw new RuntimeException('Backup failed');
}
function writeRow($table,$values,$id=null) {
    global $db,$table_prefix;
    $keys=array_keys($values);$params=array_values($values);
    if ($id!==null) { $sql='UPDATE '.$table_prefix.$table.' SET '.implode(',',array_map(static fn($k)=>'`'.$k.'`=?',$keys)).' WHERE id=?';$params[]=$id; }
    else $sql='INSERT INTO '.$table_prefix.$table.' (`'.implode('`,`',$keys).'`) VALUES ('.implode(',',array_fill(0,count($keys),'?')).')';
    $q=$db->prepare($sql);$q->bind_param(str_repeat('s',count($params)),...$params);$q->execute();return $id??$db->insert_id;
}
$db->begin_transaction();
try {
 foreach ($input['projects'] as $i=>$p) {
    $existing=$resolve($p['match_alias']);
    $values=['menuindex'=>$p['menuindex'],'parent'=>$parent['id'],'template'=>$reference['template'],'type'=>'document','deleted'=>0,'published'=>1,'editedon'=>time()];
    if (!$existing) $values+=['pagetitle'=>$p['title'],'alias'=>$p['match_alias'],'description'=>mb_substr($p['description'],0,255),'introtext'=>$p['description'],'content'=>'','createdon'=>time()];
    $id=writeRow('site_content',$values,$existing['id']??null);
    // Unknown end month stays unchanged: never infer an ongoing project from PDF silence.
    $tvValues=['project_start_date'=>$p['start_month'].'-01 00:00:00','project_period'=>$p['period'],'object_image'=>$p['cover'],'object_large_image'=>$p['cover']];
    if ($p['end_month']!==null) $tvValues['project_end_date']=$p['end_month'].'-01 00:00:00';
    if (!$existing) $tvValues['project_location']=$p['location'];
    foreach ($tvValues as $name=>$value) {
        $tv=(int)$tvIds[$name];
        $db->query("INSERT IGNORE INTO {$table_prefix}site_tmplvar_templates (tmplvarid,templateid,rank) VALUES ($tv,".(int)$reference['template'].",0)");
        $q=$db->prepare("SELECT id FROM {$table_prefix}site_tmplvar_contentvalues WHERE contentid=? AND tmplvarid=?");$q->bind_param('ii',$id,$tv);$q->execute();$matches=$q->get_result()->fetch_all(MYSQLI_ASSOC);
        if(count($matches)>1)throw new RuntimeException('Duplicate TV value');
        writeRow('site_tmplvar_contentvalues',['tmplvarid'=>$tv,'contentid'=>$id,'value'=>$value],$matches[0]['id']??null);
    }
    $q=$db->prepare("UPDATE {$table_prefix}sg_images SET sg_isactive=0 WHERE sg_rid=?");$q->bind_param('i',$id);$q->execute();
    foreach($p['gallery'] as $index=>$photo){
        $image=ltrim($photo,'/');
        $q=$db->prepare("SELECT sg_id FROM {$table_prefix}sg_images WHERE sg_rid=? AND sg_image=?");$q->bind_param('is',$id,$image);$q->execute();$matches=$q->get_result()->fetch_all(MYSQLI_ASSOC);
        if(count($matches)>1)throw new RuntimeException('Duplicate gallery image');
        if($matches){$sg=(int)$matches[0]['sg_id'];$pos=$index+1;$db->query("UPDATE {$table_prefix}sg_images SET sg_isactive=1,sg_index=$pos WHERE sg_id=$sg");}
        else writeRow('sg_images',['sg_rid'=>$id,'sg_image'=>$image,'sg_title'=>'Фото объекта '.($index+1),'sg_description'=>'','sg_properties'=>'{}','sg_add'=>'','sg_isactive'=>1,'sg_index'=>$index+1,'sg_createdon'=>date('Y-m-d H:i:s')]);
    }
 }
 $db->commit();
} catch(Throwable $e) {$db->rollback();throw new RuntimeException('Import failed; backup: '.$backup,0,$e);}
$bootstrap='define("MODX_API_MODE",true);define("MODX_BASE_PATH",'.var_export(MODX_BASE_PATH,true).');define("MODX_BASE_URL","/");define("MODX_SITE_URL","http://localhost/");require MODX_BASE_PATH."index.php";$modx->clearCache("full");';
$process=proc_open([PHP_BINARY,'-r',$bootstrap],[0=>['pipe','r'],1=>['pipe','w'],2=>['pipe','w']],$pipes);
if(!is_resource($process))throw new RuntimeException('Imported; clear CMS cache manually');
fclose($pipes[0]);$out=stream_get_contents($pipes[1]);fclose($pipes[1]);$err=stream_get_contents($pipes[2]);fclose($pipes[2]);
if(proc_close($process)!==0)throw new RuntimeException('Imported; cache refresh failed: '.$err);
echo json_encode(['mode'=>'applied','backup'=>$backup,'plan'=>$plan],JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE)."\n";
