$rid=(int)$modx->documentIdentifier;$row=$modx->getDocument($rid);$v=$modx->getTemplateVarOutput(['object_image','object_large_image','project_start_date','project_end_date','project_location','project_customer','project_tags'],$rid);
$data=$row;foreach($v as $k=>$val)$data['tv.'.$k]=$val;$data=include MODX_BASE_PATH.'assets/snippets/metatrest/prepare-projects.php';
$e=static fn($s)=>str_replace(['[',']','`'],['&#91;','&#93;','&#96;'],htmlspecialchars((string)$s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'));
if (($mode ?? '') === 'headline') return $e(($row['alias'] ?? '') === 'marine-structures' ? 'Мегапроект ПАО «НОВАТЭК» у села Белокаменка в Кольском заливе: два сухих дока для сборки крупнотоннажных модулей СПГ-оборудования' : $row['pagetitle']);
if(($mode??'')==='intro')return nl2br($e($row['introtext']?:$row['description']),false);
if (($mode ?? '') === 'content') {
    $content = (string)($row['content'] ?? '');
    // Legacy WebLink targets are not editorial project descriptions.
    return preg_match('~^/?projects/?\#project-\d+$~D', trim($content)) ? '' : $content;
}
if(($mode??'')==='meta'){ $out='';foreach(['project_location'=>'meta-pin','project_customer'=>'meta-building'] as $key=>$icon)if(trim($v[$key]??'')!=='')$out.='<li class="flex"><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#'.$icon.'"></use></svg><span>'.$e($v[$key]).'</span></li>';if($data['project_period_full']!=='')$out.='<li class="flex"><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#meta-calendar"></use></svg><span>'.$e($data['project_period_full']).'</span></li>';return $out;}
return $modx->runSnippet('MetaTrestObjectData');