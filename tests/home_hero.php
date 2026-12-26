<?php
require dirname(__DIR__).'/scripts/lib/Deployment.php';
$d=new Deployment(dirname(__DIR__));$source=$d->prefix;
$fixture=$source.'hero_test_'.bin2hex(random_bytes(4)).'_';$created=[];
$check=static function($ok,$message){if(!$ok)throw new RuntimeException($message);};
try {
 foreach(['site_content','system_settings','site_templates','site_tmplvars','site_tmplvar_templates','site_tmplvar_contentvalues'] as $table){$d->db->query("CREATE TABLE `$fixture$table` LIKE `$source$table`");$created[]=$fixture.$table;}
 $d->prefix=$fixture;
 $d->execute("INSERT INTO {$fixture}site_content (id,pagetitle,alias,published) VALUES (876001,'Home fixture','home',1)");
 $d->execute("INSERT INTO {$fixture}system_settings (setting_name,setting_value) VALUES ('site_start','876001')");
 $d->execute("INSERT INTO {$fixture}site_templates (id,templatename,content) VALUES (765001,'Minimal Template','[*content*]')");
 $d->execute("INSERT INTO {$fixture}site_tmplvars (id,name,type) VALUES (654001,'object_image','image')");
 $migration=require $d->root.'/migrations/003_home_hero.php';$migration($d,false);
 $check($d->uniqueId('site_content','alias','home-hero')===null,'Dry run wrote resource');
 $migration($d,true);$rid=$d->uniqueId('site_content','alias','home-hero');
 $row=$d->rows("SELECT * FROM {$fixture}site_content WHERE id=?",[$rid])[0];
 $check((int)$row['parent']===876001&&(int)$row['published']===0&&(int)$row['hidemenu']===1,'Resource is public or under wrong parent');
 $check(count($d->rows("SELECT * FROM {$fixture}site_tmplvar_contentvalues WHERE contentid=?",[$rid]))===7,'Not all values are in the single resource');
 $stat=$d->uniqueId('site_tmplvars','name','about_stat_2_value');
 $d->execute("UPDATE {$fixture}site_tmplvar_contentvalues SET value='42+' WHERE contentid=? AND tmplvarid=?",[$rid,$stat]);
 $d->execute("UPDATE {$fixture}site_content SET introtext='Editor text <safe>' WHERE id=?",[$rid]);
 $migration($d,true);
 $check(count($d->rows("SELECT id FROM {$fixture}site_content WHERE alias='home-hero'"))===1,'Resource duplicated');
 $check($d->rows("SELECT introtext FROM {$fixture}site_content WHERE id=?",[$rid])[0]['introtext']==='Editor text <safe>','Editorial text reset');
 $adapter=new class($d->db) {
  public function __construct(private mysqli $db){}
  public function query($sql){return $this->db->query($sql);}
  public function makeArray($q){return $q->fetch_all(MYSQLI_ASSOC);}
 };
 $modx=new class($adapter,$fixture,$d->root) {
  public array $config=['site_start'=>876001];
  public function __construct(public object $db,private string $prefix,private string $root){}
  public function runSnippet($name,$args){if($name!=='MetaTrestDownload')throw new RuntimeException('Unexpected nested snippet');return '<a class="'.$args['class'].'" href="/projects.pdf">'.$args['label'].'</a>';}
  public function getFullTableName($name){return $this->prefix.$name;}
  public function parseChunk($name,$data,$start,$end){$html=file_get_contents($this->root.'/cms-src/chunks/'.$name.'.tpl');foreach($data as $k=>$v)$html=str_replace($start.$k.$end,$v,$html);return $html;}
 };
 $render=static function($modx,$root){return eval(file_get_contents($root.'/cms-src/snippets/MetaTrestHero.php'));};
 $html=$render($modx,$d->root);
 $check(str_contains($html,'Editor text &lt;safe&gt;'),'Editor text not rendered safely');
 $check(str_contains($html,'42<span class="metric-sign">+</span>'),'Statistic edits not rendered');
 $check(substr_count($html,'class="data metric-l flex"')===3&&!str_contains($html,'[+'),'Incomplete block');
 $check(str_contains($html,'/assets/img/hero.webp'),'Image missing');
 $check(!str_contains($html,'[!')&&str_contains($html,'href="/projects.pdf"'),'Download snippet leaked into output');
 $check(str_contains($html,'<span class="metric-sign">&gt;</span>15 000 т'),'Leading greater sign missing');
 $check(str_contains($html,'id="hero-title">Home fixture</h1>'),'Heading not copied from home');
 $modx->config['site_start']=1;$check($render($modx,$d->root)==='','Resource from another parent accepted');
 echo "PASS: single resource, portable IDs, dry run, unpublished data rendering, escaped text, three statistics, preserved editor changes, repeated migration.\n";
} finally {
 foreach(array_reverse($created) as $table){if(!str_starts_with($table,$fixture))throw new RuntimeException('Unsafe cleanup');$d->db->query("DROP TABLE `$table`");}
}
