<?php
require dirname(__DIR__).'/scripts/lib/Deployment.php';
$d=new Deployment(dirname(__DIR__));$source=$d->prefix;$fixture=$source.'captions_test_'.bin2hex(random_bytes(4)).'_';$created=[];
$check=static function($ok,$message){if(!$ok)throw new RuntimeException($message);};
try {
 foreach(['site_content','sg_images'] as $table){$d->db->query("CREATE TABLE `$fixture$table` LIKE `$source$table`");$created[]=$fixture.$table;}
 $d->prefix=$fixture;$input=json_decode(file_get_contents($d->root.'/migrations/005-marine-gallery-captions.json'),true);
 $d->execute("INSERT INTO {$fixture}site_content (id,alias,pagetitle) VALUES (654001,'marine-structures','Marine'),(654002,'other-project','Other')");
 foreach([654001,654002] as $id)for($n=1;$n<=6;$n++)$d->execute("INSERT INTO {$fixture}sg_images (sg_rid,sg_image,sg_title,sg_description,sg_properties,sg_add,sg_isactive,sg_index,sg_createdon) VALUES (?,?,?,'','{}','',1,?,NOW())",[$id,sprintf('assets/images/projects/marine-structures/gallery-%02d.webp',$n),$n===3?'Keep third caption':'Фото объекта '.$n,$n]);
 $migration=require $d->root.'/migrations/005_marine_gallery_captions.php';
 $before=$d->rows("SELECT * FROM {$fixture}sg_images ORDER BY sg_id");$migration($d,false);
 $check($before===$d->rows("SELECT * FROM {$fixture}sg_images ORDER BY sg_id"),'Dry run wrote captions');
 $migration($d,true);$after=$d->rows("SELECT * FROM {$fixture}sg_images ORDER BY sg_id");$expected=$before;
 foreach($expected as &$row)foreach($input['photos'] as $photo)if((int)$row['sg_rid']===654001&&$row['sg_image']===$photo['image'])$row['sg_title']=$photo['caption'];unset($row);
 $check($expected===$after,'Unexpected changes outside five captions');
 $migration($d,true);$check($after===$d->rows("SELECT * FROM {$fixture}sg_images ORDER BY sg_id"),'Repeat changed captions');
 echo "PASS: five matched captions, third preserved, other project preserved, photos and order unchanged, dry run and repeat safe.\n";
} finally {foreach(array_reverse($created) as $table){if(!str_starts_with($table,$fixture))throw new RuntimeException('Unsafe cleanup');$d->db->query("DROP TABLE `$table`");}}
