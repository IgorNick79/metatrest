<?php
/** One deployment entry point for an existing Evolution installation. */
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require __DIR__.'/lib/Deployment.php';
try {
    $options=array_slice($argv,1);
    foreach($options as $option) if(!in_array($option,['--apply','--dry-run'],true)) throw new RuntimeException('Usage: php scripts/deploy.php [--dry-run|--apply]');
    if(count($options)>1) throw new RuntimeException('Choose --dry-run or --apply');
    (new Deployment(dirname(__DIR__)))->run(in_array('--apply',$options,true));
} catch(Throwable $e) { fwrite(STDERR,'Deployment stopped: '.$e->getMessage().PHP_EOL); exit(1); }
