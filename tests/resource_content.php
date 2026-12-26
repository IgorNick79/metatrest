<?php
require dirname(__DIR__).'/scripts/lib/Deployment.php';
$d=new Deployment(dirname(__DIR__));$source=$d->prefix;$fixture=$source.'content_test_'.bin2hex(random_bytes(4)).'_';$created=[];
$check=static function($ok,$message){if(!$ok)throw new RuntimeException($message);};
try {
 foreach(['site_content','site_templates','site_tmplvars','site_tmplvar_templates','site_tmplvar_contentvalues'] as $table){$d->db->query("CREATE TABLE `$fixture$table` LIKE `$source$table`");$created[]=$fixture.$table;}
 $d->prefix=$fixture;$input=require $d->root.'/migrations/006-resource-content-data.php';
 $d->execute("INSERT INTO {$fixture}site_templates (id,templatename) VALUES (10001,'Услуга'),(10002,'Склад')");
 $d->execute("INSERT INTO {$fixture}site_tmplvars (id,name,type) VALUES (33000,'page_stages','textarea'),(33001,'service_section_intro','textarea')");
 $ids=[];$rid=20000;
 foreach($input['resources'] as $alias=>$values){$ids[$alias]=++$rid;$d->execute("INSERT INTO {$fixture}site_content (id,alias,pagetitle,published,template) VALUES (?,?,?,1,?)",[$rid,$alias,$alias,str_starts_with($alias,'build-')?10002:10001]);}
 foreach($input['previous_stages'] as $alias=>$value)$d->execute("INSERT INTO {$fixture}site_tmplvar_contentvalues (contentid,tmplvarid,value) VALUES (?,33000,?)",[$ids[$alias],$value]);
 $metal=$input['previous_stages']['concrete'];
 $d->execute("INSERT INTO {$fixture}site_tmplvar_contentvalues (contentid,tmplvarid,value) VALUES (?,33000,?)",[$ids['metalstructures'],$metal]);
 $d->execute("UPDATE {$fixture}site_tmplvar_contentvalues SET value='Custom stage::Keep my description::' WHERE contentid=? AND tmplvarid=33000",[$ids['sheet-piling']]);
 $d->execute("INSERT INTO {$fixture}site_tmplvar_contentvalues (contentid,tmplvarid,value) VALUES (?,33001,'Editor <keep>')",[$ids['concrete']]);
 $migration=require $d->root.'/migrations/006_resource_content.php';$before=$d->rows("SELECT * FROM {$fixture}site_tmplvar_contentvalues ORDER BY id");$migration($d,false);
 $check($before===$d->rows("SELECT * FROM {$fixture}site_tmplvar_contentvalues ORDER BY id"),'Dry run wrote content');
 $migration($d,true);$after=$d->rows("SELECT * FROM {$fixture}site_tmplvar_contentvalues ORDER BY id");$migration($d,true);
 $check($after===$d->rows("SELECT * FROM {$fixture}site_tmplvar_contentvalues ORDER BY id"),'Repeated migration changed content');
 $check($d->rows("SELECT value FROM {$fixture}site_tmplvar_contentvalues WHERE contentid=? AND tmplvarid=33000",[$ids['metalstructures']])[0]['value']===$metal,'Metal stages changed');
 $adapter=new class($d->db){public function __construct(private mysqli $db){}public function query($sql){return $this->db->query($sql);}public function makeArray($q){return $q->fetch_all(MYSQLI_ASSOC);}};
 $modx=new class($adapter,$fixture,$d->root){
  public int $documentIdentifier=0;
  public function __construct(public object $db,private string $prefix,private string $root){}
  public function getFullTableName($name){return $this->prefix.$name;}
  public function getTemplateVarOutput($names,$id){$out=[];foreach($this->db->makeArray($this->db->query("SELECT t.name,v.value FROM {$this->prefix}site_tmplvars t JOIN {$this->prefix}site_tmplvar_contentvalues v ON t.id=v.tmplvarid WHERE v.contentid=".(int)$id)) as $row)if(in_array($row['name'],$names,true))$out[$row['name']]=$row['value'];return $out;}
  public function parseChunk($name,$data,$start,$end){$html=file_get_contents($this->root.'/cms-src/chunks/'.$name.'.tpl');foreach($data as $k=>$v)$html=str_replace($start.$k.$end,$v,$html);return $html;}
  public function runSnippet($name,$args=[]){if(!in_array($name,['MetaTrestPageContent','MetaTrestStages'],true))throw new RuntimeException('Unexpected snippet');$modx=$this;extract($args);return eval(file_get_contents($this->root.'/cms-src/snippets/'.$name.'.php'));}
 };
 foreach($input['resources'] as $alias=>$values){
  $modx->documentIdentifier=$ids[$alias];
  if(str_starts_with($alias,'build-')){
   $check(substr_count($modx->runSnippet('MetaTrestPageContent',['mode'=>'factors']),'<li>')===4,'Context factors missing: '.$alias);
   $scheme=$modx->runSnippet('MetaTrestPageContent',['mode'=>'scheme']);$check(str_contains($scheme,'diagram.webp')&&str_contains($scheme,'diagram-mobile.webp'),'Responsive scheme missing');
  }else{
   $check(substr_count($modx->runSnippet('MetaTrestPageContent',['mode'=>'products']),'class="service-product ')===4,'Products missing: '.$alias);
   $check(substr_count($modx->runSnippet('MetaTrestPageContent',['mode'=>'benefits']),'class="service-advantage ')===4,'Benefits missing: '.$alias);
   $check(substr_count($modx->runSnippet('MetaTrestPageContent',['mode'=>'stages']),'class="service-stage flex"')===($alias==='sheet-piling'?1:6),'TV stages not used: '.$alias);
  }
 }
 $modx->documentIdentifier=$ids['concrete'];$check($modx->runSnippet('MetaTrestPageContent',['mode'=>'lead'])==='Editor &lt;keep&gt;','Existing intro overwritten or unsafe');
 $tv=$d->uniqueId('site_tmplvars','name','service_products');
 $d->execute("UPDATE {$fixture}site_tmplvar_contentvalues SET value='Edited <title>::Edited description::javascript:alert(1)' WHERE contentid=? AND tmplvarid=?",[$ids['concrete'],$tv]);
 $html=$modx->runSnippet('MetaTrestPageContent',['mode'=>'products']);$check(str_contains($html,'Edited &lt;title&gt;')&&!str_contains($html,'<img')&&!str_contains($html,'javascript:'),'TV edits not rendered safely');
 $modx->documentIdentifier=$ids['build-retail'];$tv=$d->uniqueId('site_tmplvars','name','context_scheme_mobile');
 $d->execute("UPDATE {$fixture}site_tmplvar_contentvalues SET value='' WHERE contentid=? AND tmplvarid=?",[$ids['build-retail'],$tv]);
 $check(!str_contains($modx->runSnippet('MetaTrestPageContent',['mode'=>'scheme']),'<source'),'Empty mobile scheme not falling back to desktop');
 $check(!str_contains(file_get_contents($d->root.'/cms-src/snippets/MetaTrestPageContent.php'),'json_decode'),'Runtime JSON still used');
 // Evaluate ManagerManager rules with recorded widgets, using different template IDs.
 foreach(['mm_widget_tags','mm_widget_showimagetvs','mm_createTab','mm_moveFieldsToTab','mm_ddMultipleFields','mm_renameField','mm_hideFields','mm_hideTabs'] as $function)eval('function '.$function.'(...$args){$GLOBALS["manager_calls"][]=["'.$function.'",$args];}');
 $managerDb=new class($d->db){
  public function __construct(private mysqli $db){}
  public function query($sql){return $this->db->query($sql);}
  public function select($fields,$table,$where){return $this->query("SELECT $fields FROM $table WHERE $where");}
  public function getValue($q){return $q->fetch_row()[0]??null;}
 };
 $manager=new class($managerDb,$fixture){public function __construct(public object $db,private string $prefix){}public function getFullTableName($name){return $this->prefix.$name;}};
 $rules=static function($modx,$content,$root){$GLOBALS['manager_calls']=[];eval(file_get_contents($root.'/cms-src/chunks/mm_rules.tpl'));return $GLOBALS['manager_calls'];};
 foreach([10001=>['service_products','service_benefits','service_stages_title','page_stages'],10002=>['context_factors','context_scheme_image','context_scheme_mobile','page_stages']] as $template=>$fields){
  $calls=$rules($manager,['template'=>$template,'alias'=>'fixture'],$d->root);$moved='';$tables=[];
  foreach($calls as [$function,$args]){if($function==='mm_moveFieldsToTab')$moved.=','.$args[0];if($function==='mm_ddMultipleFields')$tables[]=$args[0];}
  foreach($fields as $field)$check(in_array($field,explode(',',$moved),true),'Manager field missing: '.$field);
  $check(in_array('page_stages',$tables,true),'Manager stages widget missing');
 }
 echo "PASS: 12 resources, different IDs, preserved edits, legacy stage conversion, metal stages unchanged, TV-driven products/benefits/context/schemes, safe rendering, repeated import.\n";
} finally {foreach(array_reverse($created) as $table){if(!str_starts_with($table,$fixture))throw new RuntimeException('Unsafe cleanup');$d->db->query("DROP TABLE `$table`");}}
