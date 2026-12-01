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
$backup=$root.'/backups/parameters-'.date('Ymd-His'); mkdir($backup,0777,true);
foreach(['site_content','site_templates','site_tmplvars','site_tmplvar_templates','site_tmplvar_contentvalues','site_htmlsnippets','site_snippets'] as $table) file_put_contents($backup.'/'.$table.'.json',json_encode($db->query('SELECT * FROM '.$table_prefix.$table)->fetch_all(MYSQLI_ASSOC),JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT));
function saveRow($table,$key,$value,$data) { global $db,$table_prefix; $table=$table_prefix.$table; $q=$db->prepare("SELECT id FROM $table WHERE $key=? LIMIT 1"); $q->bind_param('s',$value); $q->execute(); $id=$q->get_result()->fetch_assoc()['id']??0; if($id) { $parts=[]; foreach($data as $k=>$v)$parts[]="$k=?"; $q=$db->prepare("UPDATE $table SET ".implode(',',$parts).' WHERE id=?'); $values=array_values($data); $values[]=$id; } else { $data=[$key=>$value]+$data; $q=$db->prepare("INSERT INTO $table (".implode(',',array_keys($data)).') VALUES ('.implode(',',array_fill(0,count($data),'?')).')'); $values=array_values($data); } $q->bind_param(str_repeat('s',count($values)),...$values); $q->execute(); return (int)($id?:$db->insert_id); }
$large=saveRow('site_tmplvars','name','object_large_image',['type'=>'image','caption'=>'Большая картинка','description'=>'Изображение первого экрана страницы объекта','elements'=>'','default_text'=>'']);
$elements='@SELECT pagetitle, id FROM '.$table_prefix.'site_content WHERE parent = 3 AND published = 1 AND deleted = 0 ORDER BY menuindex, id';
$works=saveRow('site_tmplvars','name','object_works',['type'=>'listbox-multiple','caption'=>'Работы по вкладкам','description'=>'Выберите услуги для вкладок блока работ. Ctrl — выбор нескольких пунктов.','elements'=>$elements,'default_text'=>'']);
foreach($db->query("SELECT id FROM {$table_prefix}site_templates")->fetch_all(MYSQLI_ASSOC) as $t) foreach([$large,$works] as $tv) { $tid=(int)$t['id']; $db->query("INSERT IGNORE INTO {$table_prefix}site_tmplvar_templates (tmplvarid,templateid,rank) VALUES ($tv,$tid,0)"); }
$rules=$db->query("SELECT snippet FROM {$table_prefix}site_htmlsnippets WHERE name='mm_rules'")->fetch_assoc()['snippet'];
$names=array_column($db->query("SELECT name FROM {$table_prefix}site_tmplvars WHERE name NOT IN ('meta_title','meta_keywords','meta_description','meta_robots','seo_override','meta_noindex','sitemap_changefreq','sitemap_priority','sitemap_exclude') ORDER BY id")->fetch_all(MYSQLI_ASSOC),'name');
$rules.="\n// MetaTrest: content parameters\nmm_createTab('Параметры', 'parameters', '', '', '', '');\nmm_moveFieldsToTab('".implode(',',$names)."', 'parameters', '', '');\n";
saveRow('site_htmlsnippets','name','mm_rules',['snippet'=>$rules]);file_put_contents($root.'/cms-src/chunks/mm_rules.tpl',$rules);
foreach([$large=>'/assets/img/warehouse/cover.webp',$works=>'7||9||27'] as $tv=>$value) { $q=$db->prepare("INSERT INTO {$table_prefix}site_tmplvar_contentvalues (tmplvarid,contentid,value) SELECT ?,22,? WHERE NOT EXISTS (SELECT 1 FROM {$table_prefix}site_tmplvar_contentvalues WHERE tmplvarid=? AND contentid=22)");$q->bind_param('isi',$tv,$value,$tv);$q->execute(); }
echo "Large image TV=$large; Works TV=$works; parameters: ".implode(', ',$names)."\n";
