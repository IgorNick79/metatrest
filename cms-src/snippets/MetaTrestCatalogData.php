$data=include MODX_BASE_PATH.'assets/snippets/metatrest/prepare-card.php';
$data=include MODX_BASE_PATH.'assets/snippets/metatrest/prepare-projects.php';
$e=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
$data['catalog_photos']='';
$id=(int)$data['id'];
$rows=$modx->db->query('SELECT sg_image,sg_title FROM '.$modx->getFullTableName('sg_images').' WHERE sg_rid='.$id.' AND sg_isactive=1 ORDER BY sg_index ASC,sg_id ASC LIMIT 3');
while($row=$modx->db->getRow($rows)){ $path='/'.ltrim($row['sg_image'],'/'); $data['catalog_photos'].='<a href="'.$e($path).'"><img class="cover" src="'.$e($path).'" alt="'.$e($row['sg_title']).'" loading="lazy"></a>'; }
if($data['project_period_full']!=='') $data['project_metadata'].='<li class="flex align-center"><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#meta-calendar"></use></svg><span>'.$e($data['project_period_full']).'</span></li>';
$data['project_filter_tags']=$e($data['tv.project_tags']??'');
return $data;