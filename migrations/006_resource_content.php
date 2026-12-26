<?php
return static function(Deployment $d,bool $apply): void {
    $input=require __DIR__.'/006-resource-content-data.php';$resources=[];$templates=[];
    foreach($input['resources'] as $alias=>$values){$rows=$d->rows("SELECT id FROM {$d->prefix}site_content WHERE alias=? AND deleted=0",[$alias]);if(count($rows)!==1)throw new RuntimeException('Missing or ambiguous content resource: '.$alias);$resources[$alias]=(int)$rows[0]['id'];}
    foreach($input['definitions'] as $entry)foreach($entry['templates'] as $binding){$name=$binding['templatename'];$tid=$d->uniqueId('site_templates','templatename',$name);if($tid===null)throw new RuntimeException('Missing template '.$name);$templates[$name]=$tid;}
    $stages=$d->uniqueId('site_tmplvars','name','page_stages');if($stages===null)throw new RuntimeException('Missing page_stages TV');
    if(!$apply){echo "Would seed resource-owned service content, stages, construction context and scheme fields on 12 resources; preserve custom content.\n";return;}
    foreach($input['definitions'] as $entry){
        $definition=$entry['definition'];$vid=$d->uniqueId('site_tmplvars','name',$definition['name']);
        if($vid===null){$d->execute("INSERT INTO {$d->prefix}site_tmplvars (`".implode('`,`',array_keys($definition)).'`) VALUES ('.implode(',',array_fill(0,count($definition),'?')).')',array_values($definition));$vid=(int)$d->db->insert_id;}
        foreach($entry['templates'] as $binding){$tid=$templates[$binding['templatename']];if(!$d->rows("SELECT tmplvarid FROM {$d->prefix}site_tmplvar_templates WHERE tmplvarid=? AND templateid=?",[$vid,$tid]))$d->execute("INSERT INTO {$d->prefix}site_tmplvar_templates (tmplvarid,templateid,rank) VALUES (?,?,?)",[$vid,$tid,$binding['rank']]);}
    }
    $created=0;$replaced=0;
    foreach($input['resources'] as $alias=>$values)foreach($values as $name=>$value){
        $rid=$resources[$alias];$vid=$d->uniqueId('site_tmplvars','name',$name);if($vid===null)throw new RuntimeException('Missing TV '.$name);
        $old=$d->rows("SELECT id,value FROM {$d->prefix}site_tmplvar_contentvalues WHERE contentid=? AND tmplvarid=?",[$rid,$vid]);if(count($old)>1)throw new RuntimeException('Duplicate TV value '.$alias.' / '.$name);
        if(!$old){$d->execute("INSERT INTO {$d->prefix}site_tmplvar_contentvalues (contentid,tmplvarid,value) VALUES (?,?,?)",[$rid,$vid,$value]);$created++;}
        elseif($name==='page_stages'){
            $previous=$input['previous_stages'][$alias]??null;
            $normalize=static fn($s)=>str_replace("\r\n","\n",(string)$s);
            if($previous!==null&&substr_count($previous,'Аттестация сварщиков НАКС № АЦСТ-77-00347')===6&&$normalize($old[0]['value'])===$normalize($previous)){$d->execute("UPDATE {$d->prefix}site_tmplvar_contentvalues SET value=? WHERE id=?",[$value,$old[0]['id']]);$replaced++;}
        }
    }
    echo "Created $created missing TV values; replaced $replaced known legacy stage placeholders.\n";
};
