<?php
// Original Figma exports: desktop 14153:15728; mobile 14681:1267.
return static function(Deployment $d,bool $apply): void {
    $images=[
        'context_scheme_image'=>['diagram','7c8fb8b5646da6ac5baf3134725c60e6116065ab2bed15bd612b0d0397e68a9c'],
        'context_scheme_mobile'=>['diagram-mobile','9b1421a373d6ab35fa298a20c81b1a1cb3d75c2010adf840e79f6256baba2620'],
    ];
    $tvs=[];
    foreach($images as $name=>[$file,$hash]){
        $path=$d->root.'/public/assets/img/warehouse/'.$file.'.svg';
        if(!is_file($path)||hash_file('sha256',$path)!==$hash)throw new RuntimeException('Missing or changed Figma SVG: '.$file);
        $tvs[$name]=$d->uniqueId('site_tmplvars','name',$name);
        if($tvs[$name]===null)throw new RuntimeException('Missing scheme TV: '.$name);
    }
    $plan=[];
    foreach(['build-warehouse','build-retail','build-sports','build-industrial','build-public'] as $alias){
        $resources=$d->rows("SELECT id FROM {$d->prefix}site_content WHERE alias=? AND deleted=0",[$alias]);
        if(count($resources)!==1)throw new RuntimeException('Missing or ambiguous construction resource: '.$alias);
        $rid=(int)$resources[0]['id'];
        foreach($images as $name=>[$file]){
            $tv=$tvs[$name];$rows=$d->rows("SELECT id,value FROM {$d->prefix}site_tmplvar_contentvalues WHERE contentid=? AND tmplvarid=?",[$rid,$tv]);
            if(count($rows)>1)throw new RuntimeException('Duplicate scheme TV value: '.$alias.' / '.$name);
            $next='/assets/img/warehouse/'.$file.'.svg';$previous=ltrim((string)($rows[0]['value']??''),'/');
            if($previous===ltrim($next,'/'))continue;
            if($rows&&!in_array($previous,['assets/img/warehouse/'.$file.'.webp','assets/img/warehouse/'.$file.'.png'],true)){echo "Preserve custom scheme: $alias / $name\n";continue;}
            $plan[]=[$rows[0]['id']??null,$rid,$tv,$next];
        }
    }
    if($apply)foreach($plan as [$id,$rid,$tv,$value]){
        if($id!==null)$d->execute("UPDATE {$d->prefix}site_tmplvar_contentvalues SET value=? WHERE id=?",[$value,$id]);
        else $d->execute("INSERT INTO {$d->prefix}site_tmplvar_contentvalues (contentid,tmplvarid,value) VALUES (?,?,?)",[$rid,$tv,$value]);
    }
    echo ($apply?'Updated ':'Would update ').count($plan)." default scheme values to original desktop/mobile SVGs.\n";
};
