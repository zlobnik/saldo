<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up():void {
 foreach(['insert','update'] as $event){
 if(DB::getDriverName()==='mysql'){
 DB::unprepared("CREATE TRIGGER operations_{$event}_guard BEFORE {$event} ON operations FOR EACH ROW BEGIN IF NEW.amount_minor <= 0 OR (SELECT user_id FROM accounts WHERE id=NEW.account_id) <> (SELECT user_id FROM categories WHERE id=NEW.category_id) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Invalid amount or owner'; END IF; END");
 DB::unprepared("CREATE TRIGGER transfers_{$event}_guard BEFORE {$event} ON transfers FOR EACH ROW BEGIN IF NEW.amount_minor <= 0 OR NEW.from_account_id=NEW.to_account_id OR (SELECT user_id FROM accounts WHERE id=NEW.from_account_id) <> (SELECT user_id FROM accounts WHERE id=NEW.to_account_id) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Invalid transfer'; END IF; END");
 }elseif(DB::getDriverName()==='sqlite'){
 DB::unprepared("CREATE TRIGGER operations_{$event}_guard BEFORE {$event} ON operations WHEN NEW.amount_minor <= 0 OR (SELECT user_id FROM accounts WHERE id=NEW.account_id) <> (SELECT user_id FROM categories WHERE id=NEW.category_id) BEGIN SELECT RAISE(ABORT,'Invalid amount or owner'); END");
 DB::unprepared("CREATE TRIGGER transfers_{$event}_guard BEFORE {$event} ON transfers WHEN NEW.amount_minor <= 0 OR NEW.from_account_id=NEW.to_account_id OR (SELECT user_id FROM accounts WHERE id=NEW.from_account_id) <> (SELECT user_id FROM accounts WHERE id=NEW.to_account_id) BEGIN SELECT RAISE(ABORT,'Invalid transfer'); END");
 }
 }
 }
 public function down():void{foreach(['operations','transfers'] as $table)foreach(['insert','update'] as $event)DB::unprepared("DROP TRIGGER IF EXISTS {$table}_{$event}_guard");}
};
