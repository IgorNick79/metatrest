$query=$modx->db->query('SELECT setting_value FROM '.$modx->getFullTableName('system_settings')." WHERE setting_name='client_telegram' LIMIT 1");
$row=$modx->db->getRow($query);
$url=trim((string)($row['setting_value']??$modx->config['client_telegram']??''));
if($url===''||!filter_var($url,FILTER_VALIDATE_URL)||!preg_match('~^https?://~i',$url))return '';
$url=htmlspecialchars($url,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
return '<li><a class="flex align-center" href="'.$url.'" target="_blank" rel="noopener noreferrer">Телеграм<svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#section-link"></use></svg></a></li>';
