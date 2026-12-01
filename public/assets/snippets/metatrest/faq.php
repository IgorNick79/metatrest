<?php
$values=$modx->getTemplateVarOutput(['faq_items'],$modx->documentIdentifier);
$raw=$values['faq_items']??''; $out='';
$escape=static fn($v)=>str_replace(['[',']','`'],['&#91;','&#93;','&#96;'],htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'));
foreach(explode('||',$raw) as $row){$parts=explode('::',$row,2);if(count($parts)!==2||trim($parts[0])===''||trim($parts[1])==='')continue;
$out.=$modx->parseChunk(($tpl ?? 'FaqBody8'),['question'=>$escape($parts[0]),'answer'=>nl2br($escape($parts[1]),false)],'[+', '+]');}
return $out;