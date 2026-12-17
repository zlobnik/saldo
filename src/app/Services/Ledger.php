<?php
namespace App\Services;
use App\Models\{Account,Operation,Transfer};use Illuminate\Support\Facades\DB;
class Ledger {
 public static function minor(string $s):int {$s=str_replace(',','.',$s);[$a,$b]=array_pad(explode('.',$s,2),2,'');return (int)$a*100+(int)str_pad($b,2,'0');}
 public static function money(int $n):string{return number_format($n/100,2,',',' ').' ₽';}
 public static function balance(Account $a):int {
 $income=Operation::where('account_id',$a->id)->whereHas('category',fn($q)=>$q->where('type','income'))->sum('amount_minor');
 $expense=Operation::where('account_id',$a->id)->whereHas('category',fn($q)=>$q->where('type','expense'))->sum('amount_minor');
 return $a->opening_balance_minor+$income-$expense+Transfer::where('to_account_id',$a->id)->sum('amount_minor')-Transfer::where('from_account_id',$a->id)->sum('amount_minor');
 }
 public static function audit($action,$entity=null,$id=null):void {DB::table('audit_logs')->insert(['user_id'=>auth()->id(),'action'=>$action,'entity'=>$entity,'entity_id'=>$id,'created_at'=>now()]);}
 public static function operations($uid){return Operation::with(['account','category'])->whereHas('account',fn($q)=>$q->where('user_id',$uid));}
}
