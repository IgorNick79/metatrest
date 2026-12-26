<?php
/** Private transfer archive: only public files absent from the Git index. No DB access. */
if(PHP_SAPI!=='cli'){http_response_code(403);exit;}
function runtimeCommand(array $command,string $cwd): string {
    $p=proc_open($command,[0=>['pipe','r'],1=>['pipe','w'],2=>['pipe','w']],$pipes,$cwd);
    if(!is_resource($p))throw new RuntimeException('Cannot start command: '.$command[0]);
    fclose($pipes[0]);$out=stream_get_contents($pipes[1]);fclose($pipes[1]);$err=stream_get_contents($pipes[2]);fclose($pipes[2]);
    if(proc_close($p)!==0)throw new RuntimeException($command[0].' failed: '.$err);
    return $out;
}
try {
    $options=array_slice($argv,1);
    if(count($options)>1||array_diff($options,['--dry-run','--apply']))throw new RuntimeException('Usage: php scripts/package_runtime.php [--dry-run|--apply]');
    $apply=in_array('--apply',$options,true);$root=dirname(__DIR__);$public=realpath($root.'/public');
    if(!$public)throw new RuntimeException('Missing public directory');
    // Do not add --exclude-standard: ignored uploads/dependencies must be included too.
    $raw=runtimeCommand(['git','-C',$root,'ls-files','--others','-z','--','public/'],$root);
    $tracked=array_fill_keys(array_filter(explode("\0",runtimeCommand(['git','-C',$root,'ls-files','-z','--','public/'],$root))),true);
    $excluded=[];$files=[];$bytes=0;
    $skipPrefixes=['public/assets/cache/','public/assets/.thumbs/','public/assets/backup/','public/assets/import/','public/assets/export/','public/install/'];
    foreach(array_filter(explode("\0",$raw)) as $path){
        if(isset($tracked[$path]))throw new RuntimeException('Tracked file unexpectedly selected');
        $reason='';$name=basename($path);
        if(!str_starts_with($path,'public/')||str_contains($path,"\n")||preg_match('~(?:^|/)\.\.(?:/|$)~',$path))$reason='unsafe path';
        foreach($skipPrefixes as $prefix)if(str_starts_with($path,$prefix))$reason='generated or temporary directory';
        if($path==='public/manager/includes/config.inc.php'||in_array($name,['auth.json','.htpasswd','.user.ini','php.ini','.DS_Store','Thumbs.db'],true)||str_starts_with($name,'.env')||str_starts_with($name,'.htpasswd.'))$reason='local configuration';
        if(preg_match('~\.(?:log|tmp|bak|sql(?:\.(?:gz|zip|bz2))?|dump|sqlite3?|pyc|key|pem|p12|pfx)$~i',$name))$reason='log, database, backup or key file';
        if(preg_match('~(?:^|/)(?:\.git|node_modules|__pycache__)(?:/|$)~',$path))$reason='development files';
        $full=$root.'/'.$path;$resolved=realpath($full);
        if(!$resolved||!is_file($full)||is_link($full))$reason='not a regular local file';
        if($resolved){$prefix=str_replace('\\','/',$public).'/';$resolvedPath=str_replace('\\','/',$resolved);if(DIRECTORY_SEPARATOR==='\\'){$prefix=strtolower($prefix);$resolvedPath=strtolower($resolvedPath);}if(!str_starts_with($resolvedPath,$prefix))$reason='outside public directory';}
        if($reason!==''){$excluded[$path]=$reason;continue;}
        $size=filesize($full);$bytes+=$size;$files[$path]=['bytes'=>$size,'sha256'=>hash_file('sha256',$full)];
    }
    ksort($files);ksort($excluded);
    echo count($files).' untracked/ignored public files selected ('.round($bytes/1048576,2).' MiB); '.count($excluded)." excluded.\n";
    echo "Tracked files, database configuration, cache and dumps are not included.\n";
    if(!$apply){echo "Dry run; no archive created. Use --apply.\n";exit;}
    if(!$files)throw new RuntimeException('No runtime files to archive');
    runtimeCommand(['tar','--version'],$root);
    $dir=$root.'/backups/runtime-transfer-'.date('Ymd-His').'-'.bin2hex(random_bytes(3));
    if(!mkdir($dir,0700,true))throw new RuntimeException('Cannot create private archive directory');
    $list=$dir.'/files.list';$archive=$dir.'/metatrest-runtime.tar.gz';
    if(file_put_contents($list,implode("\0",array_keys($files))."\0")===false)throw new RuntimeException('Cannot save file list');
    $manifest=['created_at'=>date(DATE_ATOM),'database_included'=>false,'tracked_files_included'=>false,'files'=>$files,'excluded'=>$excluded];
    if(file_put_contents($dir.'/manifest.json',json_encode($manifest,JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR))===false)throw new RuntimeException('Cannot save manifest');
    runtimeCommand(['tar','-czf',$archive,'-C',$root,'--null','-T',$list],$root);
    // Detect editor changes during packaging rather than shipping a mixed snapshot.
    foreach($files as $path=>$info)if(hash_file('sha256',$root.'/'.$path)!==$info['sha256'])throw new RuntimeException('Files changed during packaging; discard this archive and repeat');
    echo "Archive: $archive\nManifest: $dir/manifest.json\n";
    echo "Extract only into the private production repository root; archive entries start with public/.\n";
}catch(Throwable $e){fwrite(STDERR,'Packaging stopped: '.$e->getMessage().PHP_EOL);exit(1);}
