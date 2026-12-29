$rows=$modx->db->query('SELECT id,pagetitle,alias,template FROM '.$modx->getFullTableName('site_content')." WHERE published=1 AND deleted=0 AND template>0 AND type='document' ORDER BY parent,menuindex,id");
$out='<ul>';
while($row=$modx->db->getRow($rows)){
    if((int)$row['template']===(int)$modx->documentObject['template'])continue;
    if(in_array($row['alias'],['sitemap','404','home-hero','home-about'],true))continue;
    $url=$modx->makeUrl((int)$row['id']);
    if(!preg_match('~^(?:[a-z][a-z0-9+.-]*:|//)~i',$url))$url='/'.ltrim($url,'/');
    $e=static fn($s)=>htmlspecialchars($s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
    $out.='<li><a href="'.$e($url).'">'.$e($row['pagetitle']).'</a></li>';
}
return $out.'</ul>';
