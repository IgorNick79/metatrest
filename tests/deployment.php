<?php
// Integration checks against isolated temporary tables, never real CMS rows.
require dirname(__DIR__).'/scripts/lib/Deployment.php';
$d=new Deployment(dirname(__DIR__)); $original=$d->prefix;
$testPrefix=$original.'deploy_test_'.bin2hex(random_bytes(4)).'_';
$tables=['site_content','site_templates','site_tmplvars','site_tmplvar_templates','site_tmplvar_contentvalues','deployment_migrations'];
$created=[];
function verify(bool $condition,string $message): void { if(!$condition) throw new RuntimeException($message); }
try {
    foreach(array_slice($tables,0,5) as $table) { $d->db->query("CREATE TABLE `$testPrefix$table` LIKE `$original$table`"); $created[]=$testPrefix.$table; }
    $d->db->query("INSERT INTO {$testPrefix}site_templates SELECT * FROM {$original}site_templates");
    $d->db->query("UPDATE {$testPrefix}site_templates SET id=id+10000 ORDER BY id DESC");
    $d->db->query("INSERT INTO {$testPrefix}site_content (id,pagetitle,alias) VALUES (98765,'Services fixture','services')");
    $d->db->query("INSERT INTO {$testPrefix}site_tmplvars (id,name,type,caption) VALUES (87654,'object_image','image','Keep my caption')");
    $d->db->query("INSERT INTO {$testPrefix}site_tmplvar_contentvalues (tmplvarid,contentid,value) VALUES (87654,98765,'keep-this-photo.webp')");
    $d->prefix=$testPrefix; $migration=require $d->root.'/migrations/001_tv_schema.php';
    $migration($d,false);
    verify((int)$d->rows("SELECT COUNT(*) AS n FROM {$testPrefix}site_tmplvars")[0]['n']===1,'Dry run wrote TV data');
    $migration($d,true);
    $before=$d->rows("SELECT * FROM {$testPrefix}site_tmplvars ORDER BY id");
    $bindings=$d->rows("SELECT * FROM {$testPrefix}site_tmplvar_templates ORDER BY tmplvarid,templateid");
    verify(count($before)===20,'Missing TV definitions');
    verify($d->rows("SELECT caption FROM {$testPrefix}site_tmplvars WHERE id=87654")[0]['caption']==='Keep my caption','Existing definition overwritten');
    verify($d->rows("SELECT value FROM {$testPrefix}site_tmplvar_contentvalues")[0]['value']==='keep-this-photo.webp','Existing content overwritten');
    $works=$d->rows("SELECT elements FROM {$testPrefix}site_tmplvars WHERE name='object_works'")[0]['elements'];
    verify(str_contains($works,$testPrefix.'site_content')&&str_contains($works,'parent = 98765'),'ID/prefix substitution failed');
    verify(min(array_column($bindings,'templateid'))>=10000,'Local template IDs leaked');
    $migration($d,true);
    verify($before===$d->rows("SELECT * FROM {$testPrefix}site_tmplvars ORDER BY id"),'Repeat changed definitions');
    verify($bindings===$d->rows("SELECT * FROM {$testPrefix}site_tmplvar_templates ORDER BY tmplvarid,templateid"),'Repeat duplicated bindings');
    // Current schema reconciliation also runs after migrations have been applied.
    $values=$d->rows("SELECT * FROM {$testPrefix}site_tmplvar_contentvalues");
    $content=$d->rows("SELECT * FROM {$testPrefix}site_content");
    $partners=$d->uniqueId('site_tmplvars','name','partners_items');
    $d->execute("DELETE FROM {$testPrefix}site_tmplvar_templates WHERE tmplvarid=?",[$partners]);
    $d->execute("DELETE FROM {$testPrefix}site_tmplvars WHERE id=?",[$partners]);
    $d->execute("UPDATE {$testPrefix}site_tmplvars SET type='textarea',caption='Drift',elements='Drift',default_text='Drift',display_params='Drift' WHERE id=87654");
    $first=$d->rows("SELECT templateid FROM {$testPrefix}site_tmplvar_templates WHERE tmplvarid=87654 ORDER BY templateid")[0]['templateid'];
    $d->execute("DELETE FROM {$testPrefix}site_tmplvar_templates WHERE tmplvarid=87654 AND templateid=?",[$first]);
    $d->execute("UPDATE {$testPrefix}site_tmplvar_templates SET rank=543 WHERE tmplvarid=87654");
    $schemaCount=count(json_decode(file_get_contents($d->root.'/cms-src/tvs.json'),true));
    $drifted=$d->rows("SELECT * FROM {$testPrefix}site_tmplvars ORDER BY id");
    verify(TVSchema::sync($d,false)===($schemaCount-18),'Drift not detected');
    verify($drifted===$d->rows("SELECT * FROM {$testPrefix}site_tmplvars ORDER BY id"),'TV dry run wrote changes');
    verify(TVSchema::sync($d,true)===($schemaCount-18),'TV repair not applied');
    verify(TVSchema::sync($d,false)===0,'TV repair is not idempotent');
    verify((int)$d->rows("SELECT COUNT(*) AS n FROM {$testPrefix}site_tmplvars")[0]['n']===$schemaCount,'Missing TV not recreated');
    verify($d->uniqueId('site_tmplvars','name','partners_items')!==null,'Partners TV missing');
    $expected=json_decode(file_get_contents($d->root.'/cms-src/tvs.json'),true);
    $definition=array_values(array_filter($expected,static fn($e)=>$e['definition']['name']==='object_image'))[0]['definition'];
    $actual=$d->rows("SELECT * FROM {$testPrefix}site_tmplvars WHERE id=87654")[0];
    foreach($definition as $field=>$value) verify((string)$actual[$field]===(string)$value,'Unrepaired TV setting '.$field);
    verify($values===$d->rows("SELECT * FROM {$testPrefix}site_tmplvar_contentvalues"),'TV reconciliation changed resource values');
    verify($content===$d->rows("SELECT * FROM {$testPrefix}site_content"),'TV reconciliation changed resources');
    $ledger=$testPrefix.'deployment_migrations';
    $d->db->query("CREATE TABLE `$ledger` (migration_id VARCHAR(190) PRIMARY KEY,checksum CHAR(64),status VARCHAR(20))");$created[]=$ledger;
    $d->execute("INSERT INTO `$ledger` VALUES ('001_tv_schema',?,'applied')",[str_repeat('0',64)]);
    try { $d->run(false); throw new RuntimeException('Changed checksum accepted'); }
    catch(RuntimeException $e) { verify(str_contains($e->getMessage(),'Recorded migration changed'),'Unexpected checksum failure: '.$e->getMessage()); }
    $ctx=hash_init('sha256');foreach(['001_tv_schema.php','001-tv-schema.json'] as $f){hash_update($ctx,$f."\0");hash_update($ctx,str_replace("\r\n","\n",file_get_contents($d->root.'/migrations/'.$f)));}
    $d->execute("UPDATE `$ledger` SET checksum=?,status='failed'",[hash_final($ctx)]);
    try { $d->run(false); throw new RuntimeException('Failed migration accepted'); }
    catch(RuntimeException $e) { verify(str_contains($e->getMessage(),'Incomplete migration'),'Unexpected failure guard: '.$e->getMessage()); }
    echo "PASS: dry run, missing TVs, configuration drift, bindings/ranks, different IDs, preserved content, idempotence, immutable history, failed migration guard.\n";
} finally {
    foreach(array_reverse($created) as $table) {
        if(!str_starts_with($table,$testPrefix)) throw new RuntimeException('Unsafe fixture cleanup');
        $d->db->query("DROP TABLE `$table`");
    }
}
