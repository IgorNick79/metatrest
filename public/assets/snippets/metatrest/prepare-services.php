<?php
$e=static fn($v)=>str_replace(['[',']','`'],['&#91;','&#93;','&#96;'],htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'));
$data['service_title']=$e($data['pagetitle']); $data['service_description']=$e($data['description']); $data['service_number']=str_pad((string)$data['iteration'],2,'0',STR_PAD_LEFT);
$p=trim($data['tv.object_image']??''); if(str_starts_with($p,'assets/')) $p='/'.$p;
$data['service_image']=preg_match('~^/assets/[a-zA-Z0-9_./-]+$~D',$p)&&!str_contains($p,'..')?$e($p):'';
return $data;
