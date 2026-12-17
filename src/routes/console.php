<?php
use Illuminate\Support\Facades\{Artisan,DB};use Symfony\Component\Process\Process;
Artisan::command('finance:backup',function(){
 $dir=storage_path('app/private/backups');if(!is_dir($dir))mkdir($dir,0700,true);
 $driver=DB::getDriverName();$path=$dir.'/saldo-'.date('Ymd-His').($driver==='sqlite'?'.sqlite':'.sql');
 if($driver==='sqlite'){DB::statement('VACUUM INTO '.DB::getPdo()->quote($path));}
 elseif($driver==='mysql'){
 $config=config('database.connections.mysql');$args=[env('MYSQLDUMP_BINARY','mysqldump'),'--single-transaction','--no-tablespaces','--set-gtid-purged=OFF','--skip-comments','--triggers'];
 if(!empty($config['unix_socket']))$args[]='--socket='.$config['unix_socket'];else{$args[]='--host='.$config['host'];$args[]='--port='.$config['port'];}
 $args[]='--user='.$config['username'];$args[]=$config['database'];$p=new Process($args,null,['MYSQL_PWD'=>$config['password']??'']);$p->setTimeout(120);$p->mustRun();file_put_contents($path,preg_replace('~/\*!50017 DEFINER=`[^`]+`@`[^`]+`\*/~','',$p->getOutput()));
 }else{$this->error('Поддерживаются MySQL и SQLite.');return 1;}
 chmod($path,0600);$this->info('Резервная копия: '.$path);return 0;
})->purpose('Создать локальную резервную копию базы данных');
