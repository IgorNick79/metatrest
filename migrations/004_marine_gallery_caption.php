<?php
// Photo matched visually against correction 3 and reference sheet page 6.
return static function(Deployment $d,bool $apply): void {
    $input=json_decode(file_get_contents(__DIR__.'/004-marine-gallery-caption.json'),true,512,JSON_THROW_ON_ERROR);
    $id=$d->uniqueId('site_content','alias',$input['alias']);
    $file=$d->root.'/public/'.$input['image'];
    if($id===null||!is_file($file)||hash_file('sha256',$file)!==$input['sha256']) { echo "SKIP marine caption: project or photo does not match verified source.\n"; return; }
    $photos=$d->rows("SELECT sg_id,sg_title FROM {$d->prefix}sg_images WHERE sg_rid=? AND sg_image=? AND sg_isactive=1",[$id,$input['image']]);
    if(count($photos)!==1) { echo "SKIP marine caption: expected one matching active photo.\n"; return; }
    $photo=$photos[0];
    if($photo['sg_title']===$input['caption']) { echo "Marine gallery caption already correct.\n"; return; }
    if($photo['sg_title']!=='Фото объекта 3') { echo "SKIP marine caption: preserve an independently edited caption.\n"; return; }
    if($apply) $d->execute("UPDATE {$d->prefix}sg_images SET sg_title=? WHERE sg_id=?",[$input['caption'],$photo['sg_id']]);
    echo ($apply?'Updated':'Would update')." marine gallery-03 caption only.\n";
};
