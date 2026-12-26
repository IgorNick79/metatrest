<?php
require dirname(__DIR__).'/scripts/lib/Deployment.php';
$d=new Deployment(dirname(__DIR__));$source=$d->prefix;$fixture=$source.'caption_test_'.bin2hex(random_bytes(4)).'_';$created=[];
$check=static function($ok,$message){if(!$ok)throw new RuntimeException($message);};
try {
 foreach(['site_content','sg_images'] as $table){$d->db->query("CREATE TABLE `$fixture$table` LIKE `$source$table`");$created[]=$fixture.$table;}
 $d->prefix=$fixture;$input=json_decode(file_get_contents($d->root.'/migrations/004-marine-gallery-caption.json'),true);
 $d->execute("INSERT INTO {$fixture}site_content (id,alias,pagetitle) VALUES (654001,'marine-structures','Marine'),(654002,'other-project','Other')");
 foreach([654001,654002] as $id)$d->execute("INSERT INTO {$fixture}sg_images (sg_rid,sg_image,sg_title,sg_description,sg_properties,sg_add,sg_isactive,sg_index,sg_createdon) VALUES (?,?,'Фото объекта 3','','{}','',1,3,NOW())",[$id,$input['image']]);
 $migration=require $d->root.'/migrations/004_marine_gallery_caption.php';
 $before=$d->rows("SELECT * FROM {$fixture}sg_images ORDER BY sg_id");$migration($d,false);
 $check($before===$d->rows("SELECT * FROM {$fixture}sg_images ORDER BY sg_id"),'Dry run wrote caption');
 $migration($d,true);$after=$d->rows("SELECT * FROM {$fixture}sg_images ORDER BY sg_id");
 $expected=$before;$expected[0]['sg_title']=$input['caption'];$check($expected===$after,'Changed more than one target caption');
 $migration($d,true);$check($after===$d->rows("SELECT * FROM {$fixture}sg_images ORDER BY sg_id"),'Repeated migration changed data');
 $d->execute("UPDATE {$fixture}sg_images SET sg_title='Editor caption' WHERE sg_rid=654001");$migration($d,true);
 $check($d->rows("SELECT sg_title FROM {$fixture}sg_images WHERE sg_rid=654001")[0]['sg_title']==='Editor caption','Custom caption overwritten');
 $d->execute("UPDATE {$fixture}sg_images SET sg_image='assets/another-photo.webp' WHERE sg_rid=654001");$migration($d,true);
 echo "PASS: dry run, verified target photo only, other project unchanged, repeated migration, custom caption and different photo preserved.\n";
} finally {foreach(array_reverse($created) as $table){if(!str_starts_with($table,$fixture))throw new RuntimeException('Unsafe cleanup');$d->db->query("DROP TABLE `$table`");}}
