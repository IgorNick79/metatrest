<?php
$v=$modx->getTemplateVarOutput(['object_large_image','object_image','object_works'],$modx->documentIdentifier);
$e=static fn($s)=>str_replace(['[',']','`'],['&#91;','&#93;','&#96;'],htmlspecialchars((string)$s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'));
if(($mode??'')==='intro')return nl2br($e($modx->documentObject['introtext']??''),false);
$p=trim($v['object_large_image']?:$v['object_image']);if(str_starts_with($p,'assets/'))$p='/'.$p;
return preg_match('~^/assets/[a-zA-Z0-9_./-]+$~D',$p)&&!str_contains($p,'..')?'<img src="'.$e($p).'" alt="" fetchpriority="high">':'';