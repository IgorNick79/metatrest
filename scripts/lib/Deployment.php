<?php
require_once __DIR__.'/TVSchema.php';
final class Deployment
{
    public mysqli $db;
    public string $prefix;
    public function __construct(public string $root)
    {
        define('MODX_BASE_PATH',$root.'/public/'); define('MODX_BASE_URL','/'); define('MODX_SITE_URL','http://localhost/');
        require MODX_BASE_PATH.'manager/includes/config.inc.php';
        mysqli_report(MYSQLI_REPORT_ERROR|MYSQLI_REPORT_STRICT);
        $this->db=new mysqli($database_server,$database_user,$database_password,trim($dbase,'`'));
        $this->db->set_charset('utf8mb4'); $this->prefix=$table_prefix;
        if(!preg_match('/^[a-zA-Z0-9_]+$/D',$this->prefix)) throw new RuntimeException('Invalid table prefix');
    }
    public function rows(string $sql,array $params=[]): array
    {
        $q=$this->db->prepare($sql);
        if($params) $q->bind_param(str_repeat('s',count($params)),...$params);
        $q->execute(); return $q->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    public function execute(string $sql,array $params=[]): void
    {
        $q=$this->db->prepare($sql);
        if($params) $q->bind_param(str_repeat('s',count($params)),...$params);
        $q->execute();
    }
    public function uniqueId(string $table,string $field,string $name): ?int
    {
        $rows=$this->rows("SELECT id FROM {$this->prefix}$table WHERE `$field`=?",[$name]);
        if(count($rows)>1) throw new RuntimeException("Ambiguous $table.$field: $name");
        return isset($rows[0])?(int)$rows[0]['id']:null;
    }
    private function file(string $base,string $relative): string
    {
        $base=realpath($base); $path=realpath($base.'/'.$relative);
        if(!$path||!is_file($path)||!str_starts_with($path,$base.DIRECTORY_SEPARATOR)) throw new RuntimeException('Missing or unsafe file: '.$relative);
        return $path;
    }
    private function backup(): string
    {
        $dir=$this->root.'/backups/deploy-'.date('Ymd-His').'-'.bin2hex(random_bytes(4));
        if(!mkdir($dir,0700,true)) throw new RuntimeException('Cannot create backup');
        foreach($this->db->query('SHOW FULL TABLES')->fetch_all(MYSQLI_NUM) as [$table,$kind]) {
            if($kind!=='BASE TABLE'||!str_starts_with($table,$this->prefix)) continue;
            $safe=str_replace('`','``',$table);
            $snapshot=['create'=>$this->db->query("SHOW CREATE TABLE `$safe`")->fetch_row()[1],
                'rows'=>$this->db->query("SELECT * FROM `$safe`")->fetch_all(MYSQLI_ASSOC)];
            if(file_put_contents($dir.'/'.$table.'.json',json_encode($snapshot,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR))===false) throw new RuntimeException('Backup failed: '.$table);
        }
        echo "Backup: $dir\n"; return $dir;
    }
    private function child(array $args): void
    {
        $p=proc_open(array_merge([PHP_BINARY],$args),[0=>['pipe','r'],1=>['pipe','w'],2=>['pipe','w']],$pipes);
        if(!is_resource($p)) throw new RuntimeException('Cannot start PHP subprocess');
        fclose($pipes[0]); $out=stream_get_contents($pipes[1]); fclose($pipes[1]); $err=stream_get_contents($pipes[2]); fclose($pipes[2]);
        $status=proc_close($p); echo $out;
        if($status!==0) throw new RuntimeException('PHP subprocess failed: '.$err);
    }
    public function run(bool $apply): void
    {
        $lock='metatrest-deploy-'.substr(hash('sha256',$this->rows('SELECT DATABASE() AS db')[0]['db']),0,32);
        if((int)$this->rows('SELECT GET_LOCK(?,0) AS acquired',[$lock])[0]['acquired']!==1) throw new RuntimeException('Another deployment is running');
        try { $this->deploy($apply); }
        finally { $this->rows('SELECT RELEASE_LOCK(?)',[$lock]); }
    }
    private function deploy(bool $apply): void
    {
        $ledger=$this->prefix.'deployment_migrations';
        $exists=(bool)$this->rows('SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=?',[$ledger]);
        $history=$exists?array_column($this->rows("SELECT * FROM `$ledger`"),null,'migration_id'):[];
        $manifest=json_decode(file_get_contents($this->root.'/migrations/manifest.json'),true,512,JSON_THROW_ON_ERROR);
        $seen=[]; $pending=[];
        foreach($manifest as $entry) {
            $id=$entry['id'];
            if(!preg_match('/^[a-z0-9_]+$/D',$id)||isset($seen[$id])) throw new RuntimeException('Invalid or duplicate migration ID');
            $seen[$id]=true; $path=$this->file($this->root.'/migrations',$entry['file']);
            $hash=hash_init('sha256');
            foreach(array_merge([$entry['file']],$entry['dependencies']??[]) as $file) { hash_update($hash,$file."\0"); hash_update($hash,str_replace("\r\n","\n",file_get_contents($this->file($this->root.'/migrations',$file)))); }
            $checksum=hash_final($hash);
            if(isset($history[$id])) {
                if($history[$id]['checksum']!==$checksum) throw new RuntimeException('Recorded migration changed: '.$id.'; create a new migration');
                if($history[$id]['status']==='applied') { echo "SKIP $id (already applied)\n"; continue; }
                throw new RuntimeException('Incomplete migration '.$id.'; inspect its backup and error in deployment_migrations before retrying');
            }
            $migration=require $path;
            if(!is_callable($migration)) throw new RuntimeException('Invalid migration '.$id);
            $migration($this,false); $pending[]=[$id,$checksum,$migration];
        }
        foreach($history as $id=>$row) if(!isset($seen[$id])) throw new RuntimeException('Recorded migration missing from files: '.$id);
        $tvChanges=TVSchema::sync($this,false);
        // Validate every element before any database write, including missing templates.
        $elements=json_decode(file_get_contents($this->root.'/cms-src/elements.json'),true,512,JSON_THROW_ON_ERROR);
        $spec=['templates'=>['site_templates','templatename','content'],'chunks'=>['site_htmlsnippets','name','snippet'],'snippets'=>['site_snippets','name','snippet']];
        $changes=0;
        foreach($elements['elements'] as $e) {
            if(!isset($spec[$e['kind']])) throw new RuntimeException('Invalid element kind');
            $content=file_get_contents($this->file($this->root.'/cms-src',$e['file']));
            [$table,$name,$field]=$spec[$e['kind']]; $id=$this->uniqueId($table,$name,$e['name']);
            if($id===null&&$e['kind']==='templates') throw new RuntimeException('Required template missing: '.$e['name']);
            $old=$id===null?null:$this->rows("SELECT `$field` AS content FROM {$this->prefix}$table WHERE id=?",[$id])[0]['content'];
            if($old!==$content) { $changes++; echo 'ELEMENT '.$e['file'].PHP_EOL; }
        }
        echo count($pending)." pending migrations; $changes changed CMS elements.\n";
        if(!$apply) { echo "Dry run only; no database writes. Use --apply.\n"; return; }
        if(!$pending&&!$changes&&!$tvChanges) echo "Already up to date.\n";
        $backup=($pending||$changes||$tvChanges)?$this->backup():'';
        if(!$exists&&$pending) $this->db->query("CREATE TABLE IF NOT EXISTS `$ledger` (migration_id VARCHAR(190) NOT NULL PRIMARY KEY, checksum CHAR(64) NOT NULL, status VARCHAR(20) NOT NULL, started_at DATETIME NOT NULL, applied_at DATETIME NULL, backup_path TEXT NOT NULL, error TEXT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        // Content migrations can seed values only after all declared TVs exist.
        if($tvChanges) TVSchema::sync($this,true);
        foreach($pending as [$id,$checksum,$migration]) {
            $this->execute("INSERT INTO `$ledger` (migration_id,checksum,status,started_at,backup_path) VALUES (?,?,'applying',NOW(),?)",[$id,$checksum,$backup]);
            try {
                $migration($this,true);
                $this->execute("UPDATE `$ledger` SET status='applied',applied_at=NOW(),error=NULL WHERE migration_id=?",[$id]);
                echo "APPLIED $id\n";
            } catch(Throwable $e) {
                $this->execute("UPDATE `$ledger` SET status='failed',error=? WHERE migration_id=?",[$e->getMessage(),$id]);
                throw new RuntimeException("Migration $id failed: ".$e->getMessage()."; backup: $backup",0,$e);
            }
        }
        if($changes) $this->child([$this->root.'/scripts/sync_modx_elements.php','import','--deploy']);
        // Schema-only changes need cache clearing too, even when element importer is a no-op.
        $code='define("MODX_API_MODE",true);define("MODX_BASE_PATH",'.var_export(MODX_BASE_PATH,true).');define("MODX_BASE_URL","/");define("MODX_SITE_URL","http://localhost/");require MODX_BASE_PATH."index.php";$modx->clearCache("full");';
        $this->child(['-r',$code]);
        echo "Deployment completed. CMS cache refreshed.\n";
    }
}
