<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up():void {
 Schema::table('users',function(Blueprint $t){$t->string('role',16)->default('user');});
 Schema::create('accounts',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->restrictOnDelete();$t->string('name',80);$t->enum('type',['card','cash','savings']);$t->bigInteger('opening_balance_minor')->default(0);$t->timestamps();$t->unique(['user_id','name']);});
 Schema::create('categories',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->restrictOnDelete();$t->string('name',80);$t->enum('type',['income','expense']);$t->string('icon',16)->default('•');$t->timestamps();$t->unique(['user_id','name','type']);});
 Schema::create('operations',function(Blueprint $t){$t->id();$t->foreignId('account_id')->constrained()->restrictOnDelete();$t->foreignId('category_id')->constrained()->restrictOnDelete();$t->bigInteger('amount_minor');$t->date('op_date');$t->string('note',255)->nullable();$t->timestamps();$t->index(['account_id','op_date']);});
 Schema::create('transfers',function(Blueprint $t){$t->id();$t->foreignId('from_account_id')->constrained('accounts')->restrictOnDelete();$t->foreignId('to_account_id')->constrained('accounts')->restrictOnDelete();$t->bigInteger('amount_minor');$t->date('op_date');$t->string('note',255)->nullable();$t->timestamps();});
 Schema::create('audit_logs',function(Blueprint $t){$t->id();$t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();$t->string('action',80);$t->string('entity',40)->nullable();$t->unsignedBigInteger('entity_id')->nullable();$t->timestamp('created_at')->useCurrent();});
 if(DB::getDriverName()==='mysql'){
 DB::statement('ALTER TABLE operations ADD CONSTRAINT chk_operation_amount CHECK (amount_minor > 0)');
 DB::statement('ALTER TABLE transfers ADD CONSTRAINT chk_transfer_amount CHECK (amount_minor > 0), ADD CONSTRAINT chk_different_accounts CHECK (from_account_id <> to_account_id)');
 }
 }
 public function down():void{foreach(['audit_logs','transfers','operations','categories','accounts'] as $name)Schema::dropIfExists($name);Schema::table('users',fn(Blueprint $t)=>$t->dropColumn('role'));}
};