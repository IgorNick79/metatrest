<?php
$root=dirname(__DIR__);
$prepare=static function($path)use($root){$data=['longtitle'=>'Title','pagetitle'=>'Title','tv.object_image'=>$path];return eval(file_get_contents($root.'/cms-src/snippets/MetaTrestBuildData.php'));};
$check=static function($ok,$message){if(!$ok)throw new RuntimeException($message);};
$legacy=$prepare('/assets/img/build-retail.webp');
$check($legacy['build_class']==='build-retail','Existing crop lost');
$new=$prepare('assets/images/construction/new-photo.webp');
$check($new['build_image']==='/assets/images/construction/new-photo.webp','TV path not used');
$check($new['build_class']==='build-dynamic','Old photo crop applied to replacement');
$check(str_contains($new['build_image_html'],'src="/assets/images/construction/new-photo.webp"'),'Wrong rendered photo');
$changed=$prepare('/assets/images/construction/another.jpg');
$check($changed['build_image_html']!==$new['build_image_html'],'Changing TV did not change image');
foreach(['','javascript:alert(1)','/assets/../secret.jpg'] as $unsafe)$check($prepare($unsafe)['build_image_html']==='','Invalid or empty image rendered');
$chunk=file_get_contents($root.'/cms-src/chunks/BuildBody.tpl');
$check(str_contains($chunk,'[+build_image_html+]')&&!str_contains($chunk,'/assets/img/'),'Hardcoded image remains in card');
echo "PASS: TV image used, replacement propagated, legacy crop retained, new image uses cover, invalid paths omitted.\n";
