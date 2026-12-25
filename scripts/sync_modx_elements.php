<?php
/** Read-only CMS export. Files are exact DB content, without BOM or wrappers. */
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
$mode=$argv[1]??'export';
if(!in_array($mode,['export','import','check'],true)){fwrite(STDERR,"Usage: php scripts/sync_modx_elements.php [export|import|check]\n");exit(2);}
$root=dirname(__DIR__);
define('MODX_BASE_PATH',$root.'/public/');define('MODX_BASE_URL','/');define('MODX_SITE_URL','https://metatrest.local/');
require MODX_BASE_PATH.'manager/includes/config.inc.php';
$db=new mysqli($database_server,$database_user,$database_password,trim($dbase,'`'));$db->set_charset('utf8mb4');
if($mode==='import'){
 $manifestPath=$root.'/cms-src/elements.json';
 if(!is_file($manifestPath))throw new RuntimeException('Run export first to generate elements.json');
 $manifest=json_decode(file_get_contents($manifestPath),true,512,JSON_THROW_ON_ERROR);
 $specs=['templates'=>['site_templates','templatename','content'],'chunks'=>['site_htmlsnippets','name','snippet'],'snippets'=>['site_snippets','name','snippet']];
 $deploy=in_array('--deploy',$argv,true);
 $only=null;foreach($argv as $arg)if(str_starts_with($arg,'--only='))$only=substr($arg,7);
 $matched=false;
 $pending=[];$conflicts=[];
 foreach($manifest['elements'] as $entry){
  if($only!==null&&$entry['file']!==$only)continue;
  $matched=true;
  $kind=$entry['kind'];if(!isset($specs[$kind]))throw new RuntimeException('Invalid element kind');
  [$table,$nameField,$field]=$specs[$kind];$id=(int)$entry['id'];
  $base=realpath($root.'/cms-src');$file=realpath($base.'/'.$entry['file']);
  if(!$file||!str_starts_with(strtolower($file),strtolower($base.DIRECTORY_SEPARATOR)))throw new RuntimeException('Missing or invalid file: '.$entry['file']);
  $content=file_get_contents($file);$fileHash=hash('sha256',$content);
  $row=$db->query("SELECT * FROM `$table_prefix$table` WHERE id=$id")->fetch_assoc();
  if(!$row||$row[$nameField]!==$entry['name']){
   $q=$db->prepare("SELECT * FROM `$table_prefix$table` WHERE `$nameField`=?");$q->bind_param('s',$entry['name']);$q->execute();$matches=$q->get_result()->fetch_all(MYSQLI_ASSOC);
   if(count($matches)>1)throw new RuntimeException('Duplicate element name: '.$entry['name']);
   $row=$matches[0]??null;
   if(!$row){
    if(!$deploy||$kind==='templates')throw new RuntimeException('Missing element: '.$entry['file'].' (deployment can create chunks/snippets with --deploy)');
    $pending[]=['table'=>$table,'field'=>$field,'nameField'=>$nameField,'name'=>$entry['name'],'id'=>0,'content'=>$content,'before'=>null];continue;
   }
   $id=(int)$row['id'];
  }
  $dbHash=hash('sha256',$row[$field]);
  if($fileHash===$dbHash||(!$deploy&&$fileHash===$entry['sha256']))continue;
  if(!$deploy&&$dbHash!==$entry['sha256']){$conflicts[]=$entry['file'];continue;}
  $pending[]=['table'=>$table,'field'=>$field,'id'=>$id,'content'=>$content,'before'=>$row];
 }
 if($only!==null&&!$matched)throw new RuntimeException('Element not found in manifest: '.$only);
 if($conflicts){fwrite(STDERR,"Conflicting changes in DB and files:\n".implode("\n",$conflicts)."\nNothing imported.\n");exit(1);}
 if($pending){
  $backup=$root.'/backups/elements-import-'.date('Ymd-His').'-'.bin2hex(random_bytes(3));mkdir($backup,0777,true);
  file_put_contents($backup.'/elements.json',json_encode(array_map(static fn($v)=>['table'=>$v['table'],'before'=>$v['before']],$pending),JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR));
  foreach($pending as $item){$table=$item['table'];$field=$item['field'];if($item['id']){$q=$db->prepare("UPDATE `$table_prefix$table` SET `$field`=? WHERE id=?");$q->bind_param('si',$item['content'],$item['id']);}else{$nf=$item['nameField'];$q=$db->prepare("INSERT INTO `$table_prefix$table` (`$nf`,`$field`) VALUES (?,?)");$q->bind_param('ss',$item['name'],$item['content']);}$q->execute();}
  // Rebuild CMS caches through the supported API.
  // Bootstrap the CMS in a fresh process: config.inc.php was already loaded here.
  $bootstrap='define("MODX_API_MODE",true);define("MODX_BASE_PATH",'.var_export(MODX_BASE_PATH,true).');define("MODX_BASE_URL","/");define("MODX_SITE_URL",'.var_export(MODX_SITE_URL,true).');require MODX_BASE_PATH."index.php";$modx->clearCache("full");';
  $process=proc_open([PHP_BINARY,'-r',$bootstrap],[0=>['pipe','r'],1=>['pipe','w'],2=>['pipe','w']],$pipes);
  if(!is_resource($process))throw new RuntimeException('Imported, but could not start cache refresh. Clear cache in manager.');
  fclose($pipes[0]);$output=stream_get_contents($pipes[1]);fclose($pipes[1]);$errors=stream_get_contents($pipes[2]);fclose($pipes[2]);$status=proc_close($process);
  if($status!==0)throw new RuntimeException('Imported, but cache refresh failed. Clear cache in manager. '.$errors);
 }
 echo count($pending)." elements imported. Run export to refresh file snapshots and manifest.\n";exit;
}
$known=[4=>'home',5=>'projects',6=>'services',7=>'construction',8=>'warehouse',9=>'project',10=>'service',11=>'contacts',12=>'tenders',13=>'error'];
$specs=['templates'=>['site_templates','templatename','content','.tpl'],'chunks'=>['site_htmlsnippets','name','snippet','.tpl'],'snippets'=>['site_snippets','name','snippet','.php']];
$manifest=['format'=>1,'source'=>'Evolution CMS element content','elements'=>[]];$changed=0;$count=0;$paths=[];$backup=$root.'/backups/elements-export-'.date('Ymd-His');
foreach($specs as $kind=>[$table,$nameField,$contentField,$ext]){
 foreach($db->query("SELECT id,`$nameField`,`$contentField` FROM `$table_prefix$table` ORDER BY id")->fetch_all(MYSQLI_ASSOC) as $row){
  $id=(int)$row['id'];$name=$row[$nameField];
  $safe=$kind==='templates'&&isset($known[$id])?$known[$id]:preg_replace('/[^\pL\pN_.-]+/u','_',$name);
  $safe=trim($safe,'. ');if($safe==='')$safe='element-'.$id;
  $relative=$kind.'/'.$safe.$ext;if(isset($paths[strtolower($relative)]))$relative=$kind.'/'.$safe.'-'.$id.$ext;$paths[strtolower($relative)]=true;
  $file=$root.'/cms-src/'.$relative;$content=$row[$contentField];$hash=hash('sha256',$content);$count++;
  $manifest['elements'][]=['kind'=>$kind,'id'=>$id,'name'=>$name,'file'=>$relative,'sha256'=>$hash];
  if(!is_file($file)||hash_file('sha256',$file)!==$hash){$changed++;if($mode==='export'){
   if(is_file($file)){if(!is_dir($backup.'/'.$kind))mkdir($backup.'/'.$kind,0777,true);copy($file,$backup.'/'.$relative);}
   if(!is_dir(dirname($file)))mkdir(dirname($file),0777,true);
   if(file_put_contents($file,$content)===false)throw new RuntimeException('Cannot write '.$relative);
  }else echo "Different: $relative\n";}
 }
}
$manifestPath=$root.'/cms-src/elements.json';$json=json_encode($manifest,JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)."\n";
if($mode==='export')file_put_contents($manifestPath,$json);
else if(!is_file($manifestPath)||file_get_contents($manifestPath)!==$json){echo "Manifest differs\n";$changed++;}
echo "$count elements; $changed ".($mode==='export'?'files updated':'differences').". Database unchanged.\n";
exit($mode==='check'&&$changed?1:0);
