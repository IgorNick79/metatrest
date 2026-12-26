$escape=static fn($v)=>str_replace(['[',']','`'],['&#91;','&#93;','&#96;'],htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'));
$data['build_title']=nl2br($escape($data['longtitle']?:$data['pagetitle']),false);
$data['build_type']=$escape($data['tv.object_type']??'');
$path=trim($data['tv.object_image']??''); if(str_starts_with($path,'assets/')) $path='/'.$path;
$data['build_image']=preg_match('~^/assets/[a-zA-Z0-9_./-]+$~D',$path)&&!str_contains($path,'..')?$escape($path):'';
preg_match('~^/assets/img/build-(warehouse|retail|sports|industrial|public)\.webp$~D',$path,$match);
$data['build_class']=isset($match[1])?'build-'.$match[1]:'build-dynamic';
$data['build_image_html']=$data['build_image']!==''?'<img src="'.$data['build_image'].'" alt="" loading="lazy">':'';
return $data;