<?php
return static function(Deployment $d,bool $apply): void {
    $input=json_decode(file_get_contents(__DIR__.'/009-client-content.json'),true,512,JSON_THROW_ON_ERROR);
    $plan=[];
    $id=$d->uniqueId('site_content','alias','metalstructures');
    $tv=$d->uniqueId('site_tmplvars','name','page_stages');
    if($id!==null&&$tv!==null){
        $rows=$d->rows("SELECT id,value FROM {$d->prefix}site_tmplvar_contentvalues WHERE contentid=? AND tmplvarid=?",[$id,$tv]);
        if(count($rows)>1)throw new RuntimeException('Duplicate stage TV value');
        if($rows){
            $parts=explode('||',$rows[0]['value']);$changed=false;
            if(count($parts)===6){
                foreach($parts as $index=>$part){
                    $fields=explode('::',$part,3);
                    if(str_starts_with($fields[1]??'','Аттестация сварщиков НАКС № АЦСТ-77-00347,')){
                        $fields[1]=$input['stages'][$index];$parts[$index]=implode('::',$fields);$changed=true;
                    }
                }
                if($changed)$plan[]=["UPDATE {$d->prefix}site_tmplvar_contentvalues SET value=? WHERE id=?",[implode('||',$parts),$rows[0]['id']]];
            }
        }
    }
    foreach($input['captions'] as $alias=>$caption){
        $rid=$d->uniqueId('site_content','alias',$alias);if($rid===null)continue;
        foreach($d->rows("SELECT sg_id,sg_title FROM {$d->prefix}sg_images WHERE sg_rid=? AND sg_isactive=1",[$rid]) as $photo){
            if(trim($photo['sg_title'])!==''&&!preg_match('/^Фото объекта \d+$/u',$photo['sg_title']))continue;
            $plan[]=["UPDATE {$d->prefix}sg_images SET sg_title=? WHERE sg_id=?",[$caption,$photo['sg_id']]];
        }
    }
    if($apply)foreach($plan as [$sql,$params])$d->execute($sql,$params);
    echo ($apply?'Updated ':'Would update ').count($plan)." stage/caption records; custom text and marine photo captions preserved.\n";
};
