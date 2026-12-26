$rid=(int)$modx->documentIdentifier;$values=[];$mode=$mode??'';
foreach($modx->db->makeArray($modx->db->query("SELECT t.name,v.value FROM ".$modx->getFullTableName('site_tmplvars')." t JOIN ".$modx->getFullTableName('site_tmplvar_contentvalues')." v ON v.tmplvarid=t.id WHERE v.contentid=$rid")) as $row)$values[$row['name']]=$row['value'];
$e=static fn($s)=>str_replace(['[',']','`'],['&#91;','&#93;','&#96;'],htmlspecialchars((string)$s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'));
$text=static fn($s)=>nl2br($e($s),false);
$path=static function($s){$s=trim((string)$s);if(str_starts_with($s,'assets/'))$s='/'.$s;return preg_match('~^/assets/[a-zA-Z0-9_./-]+$~D',$s)&&!str_contains($s,'..')?$s:'';};
$rows=static function($raw){$out=[];foreach(explode('||',(string)$raw) as $row){$parts=explode('::',$row,3);if(count($parts)>=2&&trim($parts[0])!=='')$out[]=$parts;}return $out;};
if($mode==='products'){
 $out='<ul class="service-products">';
 foreach($rows($values['service_products']??'') as $item){$image=$path($item[2]??'');$out.='<li class="service-product'.($image===''?' service-product-text':'').' grid">';if($image!=='')$out.='<div class="service-product-image"><img alt="" class="cover" loading="lazy" src="'.$e($image).'"></div>';$out.='<div class="service-product-copy"><h3 class="heading service-item">'.$text($item[0]).'</h3><p class="body service-copy">'.$text($item[1]).'</p></div></li>';}
 return $out.'</ul>';
}
if($mode==='benefits'){
 $out='<ul class="service-advantages-grid grid" aria-label="Преимущества" tabindex="0">';foreach($rows($values['service_benefits']??'') as $item)$out.='<li class="service-advantage flex flex-column"><span class="data service-step" aria-hidden="true">+</span><div><h3 class="heading service-item">'.$text($item[0]).'</h3><p class="body service-copy">'.$text($item[1]).'</p></div></li>';return $out.'</ul>';
}
if($mode==='stages')return $modx->runSnippet('MetaTrestStages',['tpl'=>'PageStage10']);
if($mode==='factors'){
 $out='';foreach($rows($values['context_factors']??'') as $item)$out.='<li><span class="warehouse-square" aria-hidden="true"></span><h3 class="heading service-item">'.$text($item[0]).'</h3><p class="body service-copy">'.$text($item[1]).'</p></li>';return $out;
}
if($mode==='scheme'){
 $desktop=$path($values['context_scheme_image']??'');$mobile=$path($values['context_scheme_mobile']??'');if($desktop==='')$desktop=$mobile;if($desktop==='')return '';
 return '<picture>'.($mobile!==''?'<source media="(max-width:1024px)" srcset="'.$e($mobile).'">':'').'<img src="'.$e($desktop).'" alt="'.$e($values['context_scheme_alt']??'').'" loading="lazy"></picture>';
}
$fields=['heading'=>'service_section_title','lead'=>'service_section_intro','stage_heading'=>'service_stages_title','stage_intro'=>'service_stages_intro','benefits_heading'=>'service_benefits_title','context_heading'=>'context_title','context_lead'=>'context_intro','context_description'=>'context_description','parameters_description'=>'context_parameters_description'];
return isset($fields[$mode])?$text($values[$fields[$mode]]??''):'';
