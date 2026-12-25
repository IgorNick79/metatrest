<?php
if (PHP_SAPI !== 'cli') exit(1);
$root=dirname(__DIR__);
define('MODX_BASE_PATH',$root.'/public/');define('MODX_BASE_URL','/');define('MODX_SITE_URL','http://localhost/');
require MODX_BASE_PATH.'manager/includes/config.inc.php';
$db=new mysqli($database_server,$database_user,$database_password,trim($dbase,'`'));$db->set_charset('utf8mb4');
$apply=in_array('--apply',$argv,true);
$pages=['privacy-policy'=>'Политика обработки персональных данных','personal-data-consent'=>'Согласие на обработку персональных данных'];
if(!$apply){echo "Dry run: create template MetaTrestLegal and two published root resources, hidemenu=1. Existing page content is preserved. Use --apply.\n";exit;}
$backup=$root.'/backups/legal-'.date('Ymd-His');if(!mkdir($backup,0777,true))throw new RuntimeException('Backup failed');
foreach(['site_content','site_templates'] as $t)if(file_put_contents($backup.'/'.$t.'.json',json_encode($db->query('SELECT * FROM '.$table_prefix.$t)->fetch_all(MYSQLI_ASSOC),JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR))===false)throw new RuntimeException('Backup failed');
$name='MetaTrestLegal';$content=file_get_contents($root.'/cms-src/templates/legal.tpl');
$q=$db->prepare("SELECT id FROM {$table_prefix}site_templates WHERE templatename=?");$q->bind_param('s',$name);$q->execute();$matches=$q->get_result()->fetch_all(MYSQLI_ASSOC);if(count($matches)>1)throw new RuntimeException('Duplicate template');
if($matches){$template=(int)$matches[0]['id'];$q=$db->prepare("UPDATE {$table_prefix}site_templates SET content=? WHERE id=?");$q->bind_param('si',$content,$template);$q->execute();}
else{$q=$db->prepare("INSERT INTO {$table_prefix}site_templates (templatename,description,content) VALUES (?,'Text-only legal pages',?)");$q->bind_param('ss',$name,$content);$q->execute();$template=$db->insert_id;}
foreach($pages as $alias=>$title){
 $q=$db->prepare("SELECT id,parent FROM {$table_prefix}site_content WHERE alias=?");$q->bind_param('s',$alias);$q->execute();$matches=$q->get_result()->fetch_all(MYSQLI_ASSOC);if(count($matches)>1)throw new RuntimeException('Duplicate alias '.$alias);
 if($matches){if((int)$matches[0]['parent']!==0)throw new RuntimeException('Unexpected parent '.$alias);echo "Preserved existing $alias\n";continue;}
 $body=file_get_contents($root.'/imports/'.$alias.'.html');
 $q=$db->prepare("INSERT INTO {$table_prefix}site_content (pagetitle,alias,content,template,parent,published,hidemenu,createdon,menuindex) VALUES (?,?,?,?,0,1,1,?,990)");$now=time();$q->bind_param('sssii',$title,$alias,$body,$template,$now);$q->execute();echo "Created $alias\n";
}
$bootstrap='define("MODX_API_MODE",true);define("MODX_BASE_PATH",'.var_export(MODX_BASE_PATH,true).');define("MODX_BASE_URL","/");define("MODX_SITE_URL","http://localhost/");require MODX_BASE_PATH."index.php";$modx->clearCache("full");';
$process=proc_open([PHP_BINARY,'-r',$bootstrap],[0=>['pipe','r'],1=>['pipe','w'],2=>['pipe','w']],$pipes);
if(!is_resource($process))throw new RuntimeException('Clear CMS cache manually');
fclose($pipes[0]);$out=stream_get_contents($pipes[1]);fclose($pipes[1]);$err=stream_get_contents($pipes[2]);fclose($pipes[2]);
if(proc_close($process)!==0)throw new RuntimeException('Clear CMS cache manually: '.$err);
foreach(['chunks/EstimatePopup.tpl','chunks/Footer.tpl','templates/contacts.tpl','templates/projects.tpl','templates/services.tpl','templates/tenders.tpl'] as $element){
 $process=proc_open([PHP_BINARY,$root.'/scripts/sync_modx_elements.php','import','--deploy','--only='.$element],[0=>['pipe','r'],1=>['pipe','w'],2=>['pipe','w']],$pipes);
 if(!is_resource($process))throw new RuntimeException('Cannot import '.$element);
 fclose($pipes[0]);echo stream_get_contents($pipes[1]);fclose($pipes[1]);$errors=stream_get_contents($pipes[2]);fclose($pipes[2]);
 if(proc_close($process)!==0)throw new RuntimeException('Import failed: '.$element.' '.$errors);
}
echo "Backup: $backup\n";
