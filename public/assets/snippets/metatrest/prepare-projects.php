<?php
$e=static fn($v)=>str_replace(['[',']','`'],['&#91;','&#93;','&#96;'],htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'));
$data['project_title']=nl2br($e($data['longtitle']?:$data['pagetitle']),false); $data['project_description']=$e($data['description']);
$p=trim($data['tv.object_image']??''); if(str_starts_with($p,'assets/'))$p='/'.$p;
$data['project_image_html']=preg_match('~^/assets/[a-zA-Z0-9_./-]+$~D',$p)&&!str_contains($p,'..')?'<img class="project-photo cover" src="'.$e($p).'" alt="" loading="lazy">':'';
$parse=static function($value) { $value=trim((string)$value); if($value==='')return null; if(ctype_digit($value)) return (new DateTimeImmutable('@'.$value))->setTimezone(new DateTimeZone('Europe/Moscow')); try { return new DateTimeImmutable($value,new DateTimeZone('Europe/Moscow')); } catch(Throwable $ex) { return null; } };
$a=$parse($data['tv.project_start_date']??''); $b=$parse($data['tv.project_end_date']??'');
if ($a && $b && $b < $a) $b = null;
$months=[1=>'январь','февраль','март','апрель','май','июнь','июль','август','сентябрь','октябрь','ноябрь','декабрь'];
$full=static fn($d)=>$months[(int)$d->format('n')].' '.$d->format('Y');
$data['project_period_full']=$a?$full($a).($b?' — '.$full($b):''):($b?$full($b):'');
$data['project_years_html']=''; if($a||$b) { $first=($a??$b)->format('Y'); $last=$b?$b->format('Y'):$first; $range=$first!==$last; $data['project_years_html']='<div class="project-years flex flex-column align-center label ui" aria-label="'.$e($data['project_period_full']).'"><time datetime="'.$first.'">'.$first.'</time>'.($range?'<span aria-hidden="true"></span>'.($b?'<time datetime="'.$last.'">'.$last.'</time>':'<span>н. в.</span>'):'').'</div>'; }
return $data;
