<?php
require dirname(__DIR__).'/scripts/lib/Deployment.php';
$d=new Deployment(dirname(__DIR__));$source=$d->prefix;$fixture=$source.'svg_test_'.bin2hex(random_bytes(4)).'_';$created=[];
$check=static function($ok,$message){if(!$ok)throw new RuntimeException($message);};
try {
 foreach(['site_content','site_tmplvars','site_tmplvar_contentvalues'] as $table){$d->db->query("CREATE TABLE `$fixture$table` LIKE `$source$table`");$created[]=$fixture.$table;}
 $d->prefix=$fixture;$d->execute("INSERT INTO {$fixture}site_tmplvars (id,name,type) VALUES (654001,'context_scheme_image','image'),(654002,'context_scheme_mobile','image')");
 $i=0;foreach(['build-warehouse','build-retail','build-sports','build-industrial','build-public'] as $alias){$id=876001+$i++;$d->execute("INSERT INTO {$fixture}site_content (id,alias,pagetitle) VALUES (?,?,?)",[$id,$alias,$alias]);foreach([654001=>'diagram',654002=>'diagram-mobile'] as $tv=>$file)$d->execute("INSERT INTO {$fixture}site_tmplvar_contentvalues (contentid,tmplvarid,value) VALUES (?,?,?)",[$id,$tv,'/assets/img/warehouse/'.$file.'.webp']);}
 $d->execute("UPDATE {$fixture}site_tmplvar_contentvalues SET value='/assets/custom-scheme.svg' WHERE contentid=876002 AND tmplvarid=654001");
 $d->execute("UPDATE {$fixture}site_tmplvar_contentvalues SET value='' WHERE contentid=876003 AND tmplvarid=654002");
 $migration=require $d->root.'/migrations/007_svg_schemes.php';$before=$d->rows("SELECT * FROM {$fixture}site_tmplvar_contentvalues ORDER BY id");$migration($d,false);
 $check($before===$d->rows("SELECT * FROM {$fixture}site_tmplvar_contentvalues ORDER BY id"),'Dry run wrote values');
 $migration($d,true);$after=$d->rows("SELECT * FROM {$fixture}site_tmplvar_contentvalues ORDER BY id");$expected=$before;
 foreach($expected as &$row)if(str_ends_with($row['value'],'.webp'))$row['value']=substr($row['value'],0,-5).'.svg';unset($row);
 $check($after===$expected,'Default migration changed custom or empty image');$migration($d,true);
 $check($after===$d->rows("SELECT * FROM {$fixture}site_tmplvar_contentvalues ORDER BY id"),'Repeat changed values');
 foreach(['diagram.svg'=>['1880','960'],'diagram-mobile.svg'=>['375','384']] as $file=>[$width,$height]){
  $xml=simplexml_load_file($d->root.'/public/assets/img/warehouse/'.$file);$check((string)$xml['width']===$width&&(string)$xml['height']===$height,'SVG dimensions changed');
  $check(count($xml->xpath('//*[local-name()="image" or local-name()="text" or local-name()="script"]'))===0,'SVG depends on bitmap/fonts/script');
  $check(filesize($d->root.'/public/assets/img/warehouse/'.$file)<300000,'SVG too large');
 }
 echo "PASS: original SVG dimensions, no bitmap/font dependency, dry run, five resources, custom values preserved, repeat safe.\n";
} finally {foreach(array_reverse($created) as $table){if(!str_starts_with($table,$fixture))throw new RuntimeException('Unsafe cleanup');$d->db->query("DROP TABLE `$table`");}}
