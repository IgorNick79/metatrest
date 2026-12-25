<?php
// Resolve aliases and TV names independently on DEV and STAGE. Dates are never changed.
if (PHP_SAPI !== 'cli') exit(1);
$apply=in_array('--apply',$argv,true);
foreach(array_slice($argv,1) as $arg)if(!in_array($arg,['--apply','--dry-run'],true))throw new RuntimeException('Unknown option');
$root = dirname(__DIR__);
define('MODX_BASE_PATH', $root.'/public/');
define('MODX_BASE_URL', '/');
define('MODX_SITE_URL', 'http://localhost/');
require MODX_BASE_PATH.'manager/includes/config.inc.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli($database_server, $database_user, $database_password, trim($dbase, '`'));
$db->set_charset('utf8mb4');

$photos=json_decode(file_get_contents($root.'/imports/photo-updates.json'),true,512,JSON_THROW_ON_ERROR);
$rows=$db->query("SELECT * FROM {$table_prefix}site_content WHERE deleted=0")->fetch_all(MYSQLI_ASSOC);
$resolve=static function($alias)use($rows){$found=array_values(array_filter($rows,static fn($r)=>$r['alias']===$alias));if(count($found)!==1)throw new RuntimeException('Missing or ambiguous alias: '.$alias);return $found[0];};
$tvIds=array_column($db->query("SELECT id,name FROM {$table_prefix}site_tmplvars")->fetch_all(MYSQLI_ASSOC),'id','name');
foreach(['object_works','faq_items','object_image','object_large_image'] as $name)if(!isset($tvIds[$name]))throw new RuntimeException('Missing TV '.$name);
$construction=['build-warehouse','build-retail','build-sports','build-industrial','build-public'];
$services=['metalstructures','sheet-piling','concrete','service-4'];
foreach(array_merge($construction,$services) as $alias)$resolve($alias);
foreach($photos as $p){$resolve($p['key']);foreach(array_merge([$p['cover']],$p['gallery']) as $path){if(!preg_match('~^/assets/images/projects/[a-z0-9/_.-]+\.webp$~D',$path)||str_contains($path,'..'))throw new RuntimeException('Unsafe image path');$file=MODX_BASE_PATH.ltrim($path,'/');if(!is_file($file)||filesize($file)>300000||!getimagesize($file))throw new RuntimeException('Missing or oversized image: '.$path);}}
$db->query("SELECT sg_id,sg_rid,sg_image FROM {$table_prefix}sg_images LIMIT 0");
if(!$apply){echo "Dry run OK: construction work links on 5 pages; marine case description; remove FAQ placeholder; 36 gallery photos and 6 project covers. No dates changed. Use --apply.\n";exit;}
$backup=$root.'/backups/content-completion-'.date('Ymd-His').'-'.bin2hex(random_bytes(3));if(!mkdir($backup,0777,true))throw new RuntimeException('Backup failed');
foreach(['site_content','site_tmplvar_contentvalues','sg_images'] as $table)if(file_put_contents($backup.'/'.$table.'.json',json_encode($db->query("SELECT * FROM {$table_prefix}$table")->fetch_all(MYSQLI_ASSOC),JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR))===false)throw new RuntimeException('Backup failed');
function writeRow($table,$values,$id=null) {
    global $db,$table_prefix;
    $keys=array_keys($values);$params=array_values($values);
    if ($id!==null) { $sql='UPDATE '.$table_prefix.$table.' SET '.implode(',',array_map(static fn($k)=>'`'.$k.'`=?',$keys)).' WHERE id=?';$params[]=$id; }
    else $sql='INSERT INTO '.$table_prefix.$table.' (`'.implode('`,`',$keys).'`) VALUES ('.implode(',',array_fill(0,count($keys),'?')).')';
    $q=$db->prepare($sql);$q->bind_param(str_repeat('s',count($params)),...$params);$q->execute();return $id??$db->insert_id;
}

function setTV($id,$name,$value){global $db,$table_prefix,$tvIds;$tv=(int)$tvIds[$name];$q=$db->query("SELECT id FROM {$table_prefix}site_tmplvar_contentvalues WHERE contentid=$id AND tmplvarid=$tv")->fetch_all(MYSQLI_ASSOC);if(count($q)>1)throw new RuntimeException('Duplicate TV value');writeRow('site_tmplvar_contentvalues',['contentid'=>$id,'tmplvarid'=>$tv,'value'=>$value],$q[0]['id']??null);}
function getTV($id,$name){global $db,$table_prefix,$tvIds;$tv=(int)$tvIds[$name];return $db->query("SELECT value FROM {$table_prefix}site_tmplvar_contentvalues WHERE contentid=$id AND tmplvarid=$tv")->fetch_assoc()['value']??'';}
$db->begin_transaction();
try{
 $workIds=array_map(static fn($a)=>(int)$resolve($a)['id'],$services);
 foreach($construction as $alias){$id=(int)$resolve($alias)['id'];$old=array_filter(array_map('intval',explode('||',getTV($id,'object_works'))));setTV($id,'object_works',implode('||',array_unique(array_merge($old,$workIds))));}
 $id=(int)$resolve('build-warehouse')['id'];$faq=getTV($id,'faq_items');setTV($id,'faq_items',str_replace('Полы под стеллажную нагрузку — [уточнить].','',$faq));
 $id=(int)$resolve('marine-structures')['id'];
 $intro='Крупный промышленный объект в Заполярье. В рамках проекта МетаТрест выполнил комплекс шпунтовых работ: погружение свай, монтаж распределительного пояса и установку анкерных тяг.';
 $content='<div class="case-accordion">';
 foreach([['Об объекте','Мегапроект ПАО «НОВАТЭК» у села Белокаменка в Кольском заливе: два сухих дока для сборки крупнотоннажных модулей СПГ-оборудования.'],['Условия площадки','Объект расположен у села Белокаменка в Кольском заливе, Мурманская область. Промышленная площадка находится в Заполярье.'],['Наш объём работ','Комплекс работ по погружению шпунтовых свай длиной 19 и 21 м, монтажу распределительного пояса и установке анкерных тяг.']] as [$title,$text])$content.='<details class="case-detail"><summary><span class="heading case-question">'.$title.'</span><svg class="case-plus" aria-hidden="true"><use href="/assets/svg/sprite.svg#accordion-plus"></use></svg><svg class="case-minus" aria-hidden="true"><use href="/assets/svg/sprite.svg#accordion-minus"></use></svg></summary><div class="case-answer"><p class="body">'.$text.'</p></div></details>';
 writeRow('site_content',['introtext'=>$intro,'content'=>$content.'</div>','editedon'=>time()],$id);
 foreach($photos as $p){$id=(int)$resolve($p['key'])['id'];foreach(['object_image','object_large_image'] as $name)setTV($id,$name,$p['cover']);$db->query("UPDATE {$table_prefix}sg_images SET sg_isactive=0 WHERE sg_rid=$id");foreach($p['gallery'] as $index=>$photo){$image=ltrim($photo,'/');$q=$db->prepare("SELECT sg_id FROM {$table_prefix}sg_images WHERE sg_rid=? AND sg_image=?");$q->bind_param('is',$id,$image);$q->execute();$matches=$q->get_result()->fetch_all(MYSQLI_ASSOC);if(count($matches)>1)throw new RuntimeException('Duplicate gallery image');$pos=$index+1;if($matches){$sg=(int)$matches[0]['sg_id'];$db->query("UPDATE {$table_prefix}sg_images SET sg_isactive=1,sg_index=$pos WHERE sg_id=$sg");}else writeRow('sg_images',['sg_rid'=>$id,'sg_image'=>$image,'sg_title'=>'Фото объекта '.$pos,'sg_description'=>'','sg_properties'=>'{}','sg_add'=>'','sg_isactive'=>1,'sg_index'=>$pos,'sg_createdon'=>date('Y-m-d H:i:s')]);}}
 $db->commit();
}catch(Throwable $e){$db->rollback();throw new RuntimeException('Stopped. Backup: '.$backup,0,$e);}
foreach(['snippets/MetaTrestPageContent.php','snippets/MetaTrestProjectPage.php','templates/service.tpl','templates/warehouse.tpl','templates/project.tpl'] as $file){$p=proc_open([PHP_BINARY,$root.'/scripts/sync_modx_elements.php','import','--deploy','--only='.$file],[0=>['pipe','r'],1=>['pipe','w'],2=>['pipe','w']],$pipes);if(!is_resource($p))throw new RuntimeException('Cannot start importer');fclose($pipes[0]);echo stream_get_contents($pipes[1]);fclose($pipes[1]);$err=stream_get_contents($pipes[2]);fclose($pipes[2]);if(proc_close($p)!==0)throw new RuntimeException('Element import failed: '.$err);}
echo "Content and photos deployed. Backup: $backup\n";
