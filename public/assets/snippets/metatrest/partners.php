<?php

$v=$modx->getTemplateVarOutput(['partners_items'],$modx->documentIdentifier);$cards=[];$e=static fn($s)=>str_replace(['[',']','`'],['&#91;','&#93;','&#96;'],htmlspecialchars((string)$s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'));
foreach(explode('||',$v['partners_items']??'') as $row){$p=explode('::',$row,3);$path=trim($p[0]??'');if(str_starts_with($path,'assets/'))$path='/'.$path;if(!preg_match('~^/assets/images/partners/[a-zA-Z0-9_./% ()-]+$~D',$path)||str_contains(rawurldecode($path),'..')||!is_file(MODX_BASE_PATH.ltrim($path,'/')))continue;$url=trim($p[1]??'');$name=trim($p[2]??'');$image='<img src="'.$e($path).'" alt="'.$e($name).'" loading="lazy">';$valid=preg_match('~^https?://~i',$url)&&filter_var($url,FILTER_VALIDATE_URL);$local=str_starts_with($url,'/')&&!str_starts_with($url,'//');$cards[]=($valid||$local)?'<a class="partner-tile grid" target="_blank" rel="noopener noreferrer" href="'.$e($url).'">'.$image.'</a>':'<span class="partner-tile grid">'.$image.'</span>';}
if (!$cards) return '';
$rows = [[], []];
foreach ($cards as $index => $card) $rows[$index % 2][] = $card;
if (!$rows[1]) $rows[1] = $rows[0];
return '<div class="partners-panel flex flex-column align-center justify-center" role="group" aria-label="Партнёры и клиенты"><div class="partners-row flex justify-center">'.implode('', $rows[0]).'</div><div class="partners-row flex justify-center partners-row-offset">'.implode('', $rows[1]).'</div></div>';