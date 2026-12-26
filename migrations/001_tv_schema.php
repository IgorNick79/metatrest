<?php
// Add missing TV definitions and bindings. Existing definitions and values are preserved.
return static function(Deployment $d,bool $apply): void {
    $schema=json_decode(file_get_contents(__DIR__.'/001-tv-schema.json'),true,512,JSON_THROW_ON_ERROR);
    $services=$d->uniqueId('site_content','alias','services');
    if($services===null) throw new RuntimeException('Missing services resource');
    $missing=0; $bindings=0;
    foreach($schema as $entry) {
        $definition=$entry['definition'];
        $id=$d->uniqueId('site_tmplvars','name',$definition['name']);
        $templates=[];
        foreach($entry['templates'] as $binding) {
            $tid=$d->uniqueId('site_templates','templatename',$binding['templatename']);
            if($tid===null) throw new RuntimeException('Missing template '.$binding['templatename']);
            $templates[]=[$tid,(int)$binding['rank']];
        }
        if($id===null) {
            $missing++;
            if($apply) {
                $definition['elements']=str_replace(['{{table_prefix}}','{{services_id}}'],[$d->prefix,(string)$services],(string)$definition['elements']);
                $fields=array_keys($definition);
                foreach($fields as $field) if(!preg_match('/^[a-z_]+$/D',$field)) throw new RuntimeException('Invalid TV field');
                $d->execute('INSERT INTO '.$d->prefix.'site_tmplvars (`'.implode('`,`',$fields).'`) VALUES ('.implode(',',array_fill(0,count($fields),'?')).')',array_values($definition));
                $id=(int)$d->db->insert_id;
            }
        }
        foreach($templates as [$tid,$rank]) {
            $found=$id!==null?$d->rows("SELECT tmplvarid FROM {$d->prefix}site_tmplvar_templates WHERE tmplvarid=? AND templateid=?",[$id,$tid]):[];
            if(count($found)>1) throw new RuntimeException('Duplicate TV binding');
            if(!$found) { $bindings++; if($apply) $d->execute("INSERT INTO {$d->prefix}site_tmplvar_templates (tmplvarid,templateid,rank) VALUES (?,?,?)",[$id,$tid,$rank]); }
        }
    }
    echo ($apply?'Created':'Would create')." $missing TVs and $bindings bindings; existing TV values preserved.\n";
};
