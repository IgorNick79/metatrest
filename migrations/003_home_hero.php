<?php
return static function(Deployment $d,bool $apply): void {
    $input=json_decode(file_get_contents(__DIR__.'/003-home-hero.json'),true,512,JSON_THROW_ON_ERROR);
    $home=(int)($d->rows("SELECT setting_value FROM {$d->prefix}system_settings WHERE setting_name='site_start'")[0]['setting_value']??0);
    if(!$home||count($d->rows("SELECT id FROM {$d->prefix}site_content WHERE id=? AND deleted=0",[$home]))!==1) throw new RuntimeException('Missing homepage');
    $template=$d->uniqueId('site_templates','templatename','Minimal Template');
    if($template===null) throw new RuntimeException('Missing Minimal Template');
    $id=$d->uniqueId('site_content','alias','home-hero');
    if($id!==null) {
        $row=$d->rows("SELECT parent,deleted,template FROM {$d->prefix}site_content WHERE id=?",[$id])[0];
        if((int)$row['parent']!==$home||(int)$row['deleted']!==0||(int)$row['template']!==$template) throw new RuntimeException('Unexpected existing home-hero resource');
    }
    if(!$apply) { echo "Would prepare one hidden home-hero resource below homepage, six statistic TVs and initial values; existing content preserved.\n"; return; }
    foreach($input['tvs'] as $tv) {
        $definition=$tv['definition'];$vid=$d->uniqueId('site_tmplvars','name',$definition['name']);
        if($vid===null) {
            $d->execute("INSERT INTO {$d->prefix}site_tmplvars (`".implode('`,`',array_keys($definition)).'`) VALUES ('.implode(',',array_fill(0,count($definition),'?')).')',array_values($definition));
            $vid=(int)$d->db->insert_id;
        }
        $bindings=$d->rows("SELECT rank FROM {$d->prefix}site_tmplvar_templates WHERE tmplvarid=? AND templateid=?",[$vid,$template]);
        if(!$bindings) $d->execute("INSERT INTO {$d->prefix}site_tmplvar_templates (tmplvarid,templateid,rank) VALUES (?,?,?)",[$vid,$template,$definition['rank']]);
    }
    if($id===null) {
        // Unpublished content-only resource: editable in the manager, not a public page.
        $homeTitle=$d->rows("SELECT longtitle,pagetitle FROM {$d->prefix}site_content WHERE id=?",[$home])[0];
        $input['resource']['longtitle']=html_entity_decode(strip_tags(preg_replace('~<br\s*/?>~i', "\n", $homeTitle['longtitle']?:$homeTitle['pagetitle'])),ENT_QUOTES|ENT_HTML5,'UTF-8');
        $values=$input['resource']+['alias'=>'home-hero','parent'=>$home,'template'=>$template,'published'=>0,'hidemenu'=>1,'searchable'=>0,'cacheable'=>0,'richtext'=>1,'createdon'=>time(),'menuindex'=>90];
        $d->execute("INSERT INTO {$d->prefix}site_content (`".implode('`,`',array_keys($values)).'`) VALUES ('.implode(',',array_fill(0,count($values),'?')).')',array_values($values));
        $id=(int)$d->db->insert_id;
    }
    foreach($input['values'] as $name=>$value) {
        $vid=$d->uniqueId('site_tmplvars','name',$name);
        if($vid===null) throw new RuntimeException('Missing TV '.$name);
        if(!$d->rows("SELECT id FROM {$d->prefix}site_tmplvar_contentvalues WHERE contentid=? AND tmplvarid=?",[$id,$vid])) $d->execute("INSERT INTO {$d->prefix}site_tmplvar_contentvalues (contentid,tmplvarid,value) VALUES (?,?,?)",[$id,$vid,$value]);
    }
    echo "Home Hero resource ready: $id. Existing editorial content preserved.\n";
};
