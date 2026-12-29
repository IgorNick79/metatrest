<?php
return static function(Deployment $d,bool $apply): void {
    $template=$d->uniqueId('site_templates','templatename','Ошибка 404');
    if($template===null)throw new RuntimeException('Missing utility template');
    foreach(['sitemap'=>['Карта сайта','[!MetaTrestSitemap!]'],'404'=>['Страница не найдена','']] as $alias=>[$title,$content]){
        $id=$d->uniqueId('site_content','alias',$alias);
        if(!$apply){echo "Would prepare hidden-menu $alias resource.\n";continue;}
        if($id===null){
            $d->execute("INSERT INTO {$d->prefix}site_content (pagetitle,alias,parent,template,published,hidemenu,searchable,cacheable,content,createdon) VALUES (?,?,0,?,1,1,0,0,?,?)",[$title,$alias,$template,$content,time()]);$id=(int)$d->db->insert_id;
        }else{
            $d->execute("UPDATE {$d->prefix}site_content SET template=?,published=1,hidemenu=1,searchable=0,cacheable=0,deleted=0 WHERE id=?",[$template,$id]);
        }
        if($alias==='404'){
            if($d->rows("SELECT setting_name FROM {$d->prefix}system_settings WHERE setting_name='error_page'"))$d->execute("UPDATE {$d->prefix}system_settings SET setting_value=? WHERE setting_name='error_page'",[$id]);
            else $d->execute("INSERT INTO {$d->prefix}system_settings (setting_name,setting_value) VALUES ('error_page',?)",[$id]);
        }
        echo "Prepared $alias resource: $id.\n";
    }
};
