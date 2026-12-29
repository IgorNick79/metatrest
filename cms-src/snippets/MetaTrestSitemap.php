$query=$modx->db->query('SELECT id,parent,pagetitle,alias,template,menuindex FROM '.$modx->getFullTableName('site_content')." WHERE published=1 AND deleted=0 AND type='document' ORDER BY menuindex,id");
$all=[];while($row=$modx->db->getRow($query))$all[(int)$row['id']]=$row;
$home=(int)$modx->config['site_start'];$visible=[];
$excluded=['sitemap','404','home-hero','home-about','warehouse','project','service'];
foreach($all as $id=>$row){
    if((int)$row['template']<=0||(int)$row['template']===(int)$modx->documentObject['template']||in_array($row['alias'],$excluded,true))continue;
    $visible[$id]=$row;
}
$children=[];
foreach($visible as $id=>$row){
    $parent=(int)$row['parent'];$seen=[$id=>true];
    while($parent&&!isset($visible[$parent])){
        if(isset($seen[$parent])){$parent=0;break;}$seen[$parent]=true;$parent=(int)($all[$parent]['parent']??0);
    }
    if(isset($seen[$parent]))$parent=0;
    $children[$parent][]=$id;
}
$priority=['construction'=>10,'services'=>20,'projects'=>30,'tenders'=>40,'contacts'=>50,'privacy-policy'=>1000,'personal-data-consent'=>1001];
foreach($children as &$ids)usort($ids,static function($a,$b)use($visible,$priority,$home){
    $ka=$a===$home?-1000:($priority[$visible[$a]['alias']]??100);
    $kb=$b===$home?-1000:($priority[$visible[$b]['alias']]??100);
    return [$ka,(int)$visible[$a]['menuindex'],$a]<=>[$kb,(int)$visible[$b]['menuindex'],$b];
});unset($ids);
$e=static fn($s)=>htmlspecialchars($s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
$render=function($parent,$trail=[])use(&$render,$children,$visible,$modx,$e,$home){
    if(empty($children[$parent]))return '';
    $out='<ul>';
    foreach($children[$parent] as $id){
        if(isset($trail[$id]))continue;$next=$trail+[$id=>true];
        $url=$modx->makeUrl($id);if(!preg_match('~^(?:[a-z][a-z0-9+.-]*:|//)~i',$url))$url='/'.ltrim($url,'/');
        $out.='<li><a href="'.$e($url).'">'.$e($id===$home?'Главная':$visible[$id]['pagetitle']).'</a>'.$render($id,$next).'</li>';
    }
    return $out.'</ul>';
};
return '<nav class="sitemap-tree" aria-label="Все страницы сайта">'.$render(0).'</nav>';
