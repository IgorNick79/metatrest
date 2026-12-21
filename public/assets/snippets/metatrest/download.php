<?php
$key=($kind??'')==='requisites'?'client_file_requisites_pdf':'client_file_projects_pdf';
$query=$modx->db->query('SELECT setting_value FROM '.$modx->getFullTableName('system_settings')." WHERE setting_name='".$modx->db->escape($key)."' LIMIT 1");
$row=$modx->db->getRow($query);
$url=trim((string)($row['setting_value']??$modx->config[$key]??''));$e=static fn($s)=>htmlspecialchars($s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
if($url==='')return '<button class="'. $e($class??'button button--secondary label').'" type="button" disabled aria-disabled="true" title="Документ пока не добавлен">'.$label.'</button>';
if(str_starts_with($url,'assets/'))$url='/'.$url;
if(!(str_starts_with($url,'/')&&!str_starts_with($url,'//'))&&!(filter_var($url,FILTER_VALIDATE_URL)&&preg_match('~^https?://~i',$url)))return '';
return '<a class="'.$e($class??'button button--secondary label').'" href="'.$e($url).'" target="_blank" rel="noopener noreferrer">'.$label.'</a>';