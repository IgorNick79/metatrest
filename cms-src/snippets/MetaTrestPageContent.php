$page=$modx->getDocument($modx->documentIdentifier,'alias');
$all=json_decode(file_get_contents(MODX_BASE_PATH.'assets/data/page-content.json'),true,512,JSON_THROW_ON_ERROR);
$data=$all[$page['alias']??'']??[];$mode=$mode??'';
$e=static fn($s)=>str_replace(['[',']','`'],['&#91;','&#93;','&#96;'],htmlspecialchars((string)$s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'));
if($mode==='products'){
 if(isset($data['metal_products']))return $data['metal_products'];
 $out='<ul class="service-products">';foreach($data['products']??[] as [$title,$text])$out.='<li class="service-product service-product-text grid"><div class="service-product-copy"><h3 class="heading service-item">'.$e($title).'</h3><p class="body service-copy">'.$e($text).'</p></div></li>';return $out.'</ul>';
}
if($mode==='benefits'){
 if(isset($data['metal_benefits']))return $data['metal_benefits'];
 $out='<ul class="service-advantages-grid grid" aria-label="Порядок взаимодействия">';foreach($data['benefits']??[] as [$title,$text])$out.='<li class="service-advantage flex flex-column"><span class="data service-step" aria-hidden="true">+</span><div><h3 class="heading service-item">'.$e($title).'</h3><p class="body service-copy">'.$e($text).'</p></div></li>';return $out.'</ul>';
}
if($mode==='stages'){
 if(($page['alias']??'')==='metalstructures')return $modx->runSnippet('MetaTrestStages',['tpl'=>'PageStage10']);
 $out='';foreach($data['stages']??[] as $i=>[$title,$text])$out.=$modx->parseChunk('PageStage10',['title'=>$e($title),'text'=>$e($text),'number'=>str_pad((string)($i+1),2,'0',STR_PAD_LEFT),'index'=>$i+1,'image'=>''],'[+','+]');return $out;
}
return $e($data[$mode]??'');
