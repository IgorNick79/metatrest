<?php
// Clear only the contradictory legacy end date; preserve valid editorial dates.
if(PHP_SAPI!=='cli')exit(1);
$root=dirname(__DIR__);
define('MODX_BASE_PATH',$root.'/public/');define('MODX_BASE_URL','/');define('MODX_SITE_URL','http://localhost/');
require MODX_BASE_PATH.'manager/includes/config.inc.php';
$db=new mysqli($database_server,$database_user,$database_password,trim($dbase,'`'));$db->set_charset('utf8mb4');
$rows=$db->query("SELECT id FROM {$table_prefix}site_content WHERE alias='road-signs' AND deleted=0")->fetch_all(MYSQLI_ASSOC);
if(count($rows)!==1)throw new RuntimeException('road-signs alias must be unique');
$id=(int)$rows[0]['id'];
$rows=$db->query("SELECT v.id,t.name,v.value FROM {$table_prefix}site_tmplvar_contentvalues v JOIN {$table_prefix}site_tmplvars t ON t.id=v.tmplvarid WHERE v.contentid=$id AND t.name IN ('project_start_date','project_end_date')")->fetch_all(MYSQLI_ASSOC);
$values=array_column($rows,'value','name');
$parse=static function($v){if(trim((string)$v)==='')return null;return ctype_digit((string)$v)?(int)$v:strtotime($v);};
$start=$parse($values['project_start_date']??'');$end=$parse($values['project_end_date']??'');
if(!$start)throw new RuntimeException('Missing start date');
if(!$end||$end>=$start){echo "No contradictory end date; unchanged.\n";exit;}
if(!in_array('--apply',$argv,true)){echo "Would clear contradictory road-signs end date. Use --apply.\n";exit;}
$dir=$root.'/backups/date-fix-'.date('Ymd-His').'-'.bin2hex(random_bytes(3));if(!mkdir($dir,0777,true))throw new RuntimeException('Backup failed');
if(file_put_contents($dir.'/values.json',json_encode(['resource_id'=>$id,'values'=>$rows],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR))===false)throw new RuntimeException('Backup failed');
foreach($rows as $row)if($row['name']==='project_end_date'){$valueId=(int)$row['id'];$db->query("UPDATE {$table_prefix}site_tmplvar_contentvalues SET value='' WHERE id=$valueId");}
echo "Cleared contradictory end date. Backup: $dir. Import updated snippets next to refresh CMS cache.\n";
