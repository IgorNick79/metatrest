<?php
$e=static fn($v)=>str_replace(['[',']','`'],['&#91;','&#93;','&#96;'],htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'));
foreach(['pagetitle','description','longtitle'] as $key)$data['safe_'.$key]=$e($data[$key]??'');
$p=trim($data['tv.object_image']??'');if(str_starts_with($p,'assets/'))$p='/'.$p;
$data['safe_image']=preg_match('~^/assets/[a-zA-Z0-9_./-]+$~D',$p)&&!str_contains($p,'..')?$e($p):'';
$data['number']=str_pad((string)$data['iteration'],2,'0',STR_PAD_LEFT);
return $data;