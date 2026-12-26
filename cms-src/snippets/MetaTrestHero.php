$rows=$modx->db->makeArray($modx->db->query("SELECT id,parent,pagetitle,longtitle,introtext,content FROM ".$modx->getFullTableName('site_content')." WHERE alias='home-hero' AND deleted=0"));
if(count($rows)!==1||(int)$rows[0]['parent']!==(int)$modx->config['site_start'])return '';
$row=$rows[0];$id=(int)$row['id'];
$e=static fn($s)=>str_replace(['[',']','`'],['&#91;','&#93;','&#96;'],htmlspecialchars((string)$s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'));
$values=[];
foreach($modx->db->makeArray($modx->db->query("SELECT t.name,v.value FROM ".$modx->getFullTableName('site_tmplvars')." t JOIN ".$modx->getFullTableName('site_tmplvar_contentvalues')." v ON v.tmplvarid=t.id WHERE v.contentid=$id")) as $tv)$values[$tv['name']]=$tv['value'];
$path=trim($values['object_image']??'');if(str_starts_with($path,'assets/'))$path='/'.$path;
$data=['hero_title'=>$e($row['pagetitle']),'hero_heading'=>nl2br($e($row['longtitle']),false),'hero_intro'=>nl2br($e($row['introtext']),false),'hero_content'=>$row['content'],'hero_image'=>preg_match('~^/assets/[a-zA-Z0-9_./-]+$~D',$path)&&!str_contains($path,'..')?$e($path):''];
for($i=1;$i<=3;$i++){
 $value=trim($values['about_stat_'.$i.'_value']??'');$plus=str_ends_with($value,'+');$greater=str_starts_with($value,'>');if($greater)$value=ltrim(substr($value,1));
 $data['hero_stat_'.$i.'_value']=($greater?'<span class="metric-sign">&gt;</span>':'').$e($plus?rtrim(substr($value,0,-1)):$value).($plus?'<span class="metric-sign">+</span>':'');
 $data['hero_stat_'.$i.'_caption']=nl2br($e($values['about_stat_'.$i.'_caption']??''),false);
}
$data['hero_download']=$modx->runSnippet('MetaTrestDownload',['kind'=>'projects','class'=>'button button--secondary label button-caption-lg','label'=>'
  <span class="button-text">Скачать наши проекты <svg class="icon pdf-badge" aria-hidden="true"><use href="/assets/svg/sprite.svg#pdf-badge"></use></svg></span>
  <span class="button-icon"><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#arrow-download"></use></svg></span>
']);
return $modx->parseChunk('HeroBlock',$data,'[+','+]');
