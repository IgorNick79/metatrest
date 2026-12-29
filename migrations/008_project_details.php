<?php
// Fill missing portfolio details only. Resolve aliases and TV names separately on each server.
return static function(Deployment $d,bool $apply): void {
    $items=json_decode(file_get_contents(__DIR__.'/008-project-details.json'),true,512,JSON_THROW_ON_ERROR);
    $plan=[];
    foreach($items as $item){
        $id=$d->uniqueId('site_content','alias',$item['alias']);
        if($id===null)continue;
        $row=$d->rows("SELECT description,introtext,deleted FROM {$d->prefix}site_content WHERE id=?",[$id])[0];
        if((int)$row['deleted'])continue;
        foreach(['description','introtext'] as $field){
            if(trim((string)$row[$field])==='')$plan[]=["UPDATE {$d->prefix}site_content SET `$field`=? WHERE id=?",[$item['description'],$id]];
        }
        foreach(['project_location'=>$item['location'],'project_tags'=>$item['tags']] as $name=>$value){
            if($value==='')continue;
            $tv=$d->uniqueId('site_tmplvars','name',$name);
            if($tv===null)throw new RuntimeException('Missing TV '.$name);
            $values=$d->rows("SELECT id,value FROM {$d->prefix}site_tmplvar_contentvalues WHERE contentid=? AND tmplvarid=?",[$id,$tv]);
            if(count($values)>1)throw new RuntimeException('Duplicate TV value '.$item['alias'].' / '.$name);
            if($values&&trim((string)$values[0]['value'])!=='')continue;
            $plan[]=$values?["UPDATE {$d->prefix}site_tmplvar_contentvalues SET value=? WHERE id=?",[$value,$values[0]['id']]]:["INSERT INTO {$d->prefix}site_tmplvar_contentvalues (contentid,tmplvarid,value) VALUES (?,?,?)",[$id,$tv,$value]];
        }
    }
    if($apply)foreach($plan as [$sql,$params])$d->execute($sql,$params);
    echo ($apply?'Filled ':'Would fill ').count($plan)." missing portfolio fields; existing editorial values preserved.\n";
};
