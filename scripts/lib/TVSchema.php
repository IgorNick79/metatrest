<?php
/** Current TV configuration; resource values are deliberately outside its scope. */
final class TVSchema
{
    public static function sync(Deployment $d,bool $apply): int
    {
        $schema=json_decode(file_get_contents($d->root.'/cms-src/tvs.json'),true,512,JSON_THROW_ON_ERROR);
        if(!is_array($schema)||!array_is_list($schema)) throw new RuntimeException('Invalid TV schema');
        $allowed=['type','name','caption','description','editor_type','category','locked','elements','rank','display','display_params','default_text'];
        $services=$d->uniqueId('site_content','alias','services');
        if($services===null) throw new RuntimeException('Missing services resource');
        $names=[]; $plan=[];
        $normal=static fn($v)=>str_replace("\r\n","\n",(string)$v);
        foreach($schema as $entry) {
            $definition=$entry['definition']??[]; $name=$definition['name']??'';
            if(!preg_match('/^[a-zA-Z0-9_]+$/D',$name)||isset($names[$name])) throw new RuntimeException('Invalid or duplicate TV name: '.$name);
            $names[$name]=true;
            if(array_diff(array_keys($definition),$allowed)||array_diff($allowed,array_keys($definition))) throw new RuntimeException('Invalid TV fields: '.$name);
            $definition['elements']=str_replace(['{{table_prefix}}','{{services_id}}'],[$d->prefix,(string)$services],(string)$definition['elements']);
            $id=$d->uniqueId('site_tmplvars','name',$name);
            $existing=$id===null?null:$d->rows("SELECT * FROM {$d->prefix}site_tmplvars WHERE id=?",[$id])[0];
            $changes=[];
            foreach($definition as $field=>$value) if($existing!==null&&$normal($existing[$field])!==$normal($value)) $changes[$field]=$value;
            $bindings=[]; $seen=[];
            foreach($entry['templates']??[] as $binding) {
                $template=$binding['templatename'];
                if(isset($seen[$template])) throw new RuntimeException('Duplicate binding '.$name.' / '.$template);
                $seen[$template]=true; $tid=$d->uniqueId('site_templates','templatename',$template);
                if($tid===null) throw new RuntimeException('Missing template '.$template);
                $rank=filter_var($binding['rank'],FILTER_VALIDATE_INT);
                if($rank===false||$rank<0) throw new RuntimeException('Invalid binding rank: '.$name);
                $found=$id===null?[]:$d->rows("SELECT `rank` FROM {$d->prefix}site_tmplvar_templates WHERE tmplvarid=? AND templateid=?",[$id,$tid]);
                if(count($found)>1) throw new RuntimeException('Duplicate database binding: '.$name.' / '.$template);
                if(!$found||(int)$found[0]['rank']!==$rank) $bindings[]=[$tid,$rank,(bool)$found,$template];
            }
            if($id===null||$changes||$bindings) $plan[]=[$name,$id,$definition,$changes,$bindings];
        }
        // Complete validation precedes writes, including when called directly by tests.
        foreach($plan as [$name,$id,$definition,$changes,$bindings]) {
            if($id===null) echo "TV CREATE $name\n";
            elseif($changes) echo 'TV UPDATE '.$name.': '.implode(', ',array_keys($changes)).PHP_EOL;
            foreach($bindings as [$tid,$rank,$exists,$template]) echo 'TV BINDING '.($exists?'UPDATE ':'CREATE ').$name.' / '.$template.PHP_EOL;
            if(!$apply) continue;
            if($id===null) {
                $fields=array_keys($definition);
                $d->execute("INSERT INTO {$d->prefix}site_tmplvars (`".implode('`,`',$fields).'`) VALUES ('.implode(',',array_fill(0,count($fields),'?')).')',array_values($definition));
                $id=(int)$d->db->insert_id;
            } elseif($changes) {
                $d->execute("UPDATE {$d->prefix}site_tmplvars SET ".implode(',',array_map(static fn($f)=>"`$f`=?",array_keys($changes))).' WHERE id=?',array_merge(array_values($changes),[$id]));
            }
            foreach($bindings as [$tid,$rank,$exists]) {
                if($exists) $d->execute("UPDATE {$d->prefix}site_tmplvar_templates SET `rank`=? WHERE tmplvarid=? AND templateid=?",[$rank,$id,$tid]);
                else $d->execute("INSERT INTO {$d->prefix}site_tmplvar_templates (`tmplvarid`,`templateid`,`rank`) VALUES (?,?,?)",[$id,$tid,$rank]);
            }
        }
        echo count($plan)." TVs require configuration changes.\n";
        return count($plan);
    }
}
