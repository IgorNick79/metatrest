<?php
// Remaining five captions from reference sheet page 6, matched by photo rather than order.
return static function(Deployment $d,bool $apply): void {
    $input=json_decode(file_get_contents(__DIR__.'/005-marine-gallery-captions.json'),true,512,JSON_THROW_ON_ERROR);
    $id=$d->uniqueId('site_content','alias',$input['alias']);
    if($id===null){echo "SKIP marine captions: missing project.\n";return;}
    $plan=[];
    foreach($input['photos'] as $photo){
        $file=$d->root.'/public/'.$photo['image'];
        if(!is_file($file)||hash_file('sha256',$file)!==$photo['sha256']){echo 'SKIP unverified photo: '.$photo['image'].PHP_EOL;continue;}
        $rows=$d->rows("SELECT sg_id,sg_title FROM {$d->prefix}sg_images WHERE sg_rid=? AND sg_image=? AND sg_isactive=1",[$id,$photo['image']]);
        if(count($rows)!==1){echo 'SKIP missing or ambiguous photo: '.$photo['image'].PHP_EOL;continue;}
        $row=$rows[0];if($row['sg_title']===$photo['caption'])continue;
        if($row['sg_title']!==$photo['previous']){echo 'SKIP independently edited caption: '.$photo['image'].PHP_EOL;continue;}
        $plan[]=[$photo['caption'],$row['sg_id']];
    }
    if($apply)foreach($plan as $params)$d->execute("UPDATE {$d->prefix}sg_images SET sg_title=? WHERE sg_id=?",$params);
    echo ($apply?'Updated ':'Would update ').count($plan)." remaining marine captions; third photo untouched.\n";
};
