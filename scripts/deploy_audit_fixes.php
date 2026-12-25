<?php
if(PHP_SAPI!=='cli')exit(1);
if(!in_array('--apply',$argv,true)){echo "Use --apply to fix the contradictory KAD date and import project/service/warehouse titles and dynamic service project cards. Backups are saved by each step.\n";exit;}
$root=dirname(__DIR__);
$steps=[[$root.'/scripts/fix_project_dates.php','--apply']];
foreach(['snippets/MetaTrestRelatedProjects.php','snippets/MetaTrestProjectsData.php','templates/service.tpl','templates/warehouse.tpl','templates/project.tpl'] as $file)$steps[]=[$root.'/scripts/sync_modx_elements.php','import','--deploy','--only='.$file];
foreach($steps as $step){
 $p=proc_open(array_merge([PHP_BINARY],$step),[0=>['pipe','r'],1=>['pipe','w'],2=>['pipe','w']],$pipes);
 if(!is_resource($p))throw new RuntimeException('Cannot start deployment step');
 fclose($pipes[0]);echo stream_get_contents($pipes[1]);fclose($pipes[1]);$err=stream_get_contents($pipes[2]);fclose($pipes[2]);
 if(proc_close($p)!==0)throw new RuntimeException('Deployment stopped: '.$err);
}
echo "Audit fixes deployed. CMS caches refreshed by element importer.\n";
