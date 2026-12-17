<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;use App\Models\{User,Account,Category,Operation,Transfer};use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
 public function run():void{
 $u=User::firstOrCreate(['email'=>'demo@finflow.test'],['name'=>'Александр','password'=>Hash::make('DemoFinance2026!')]);
 User::firstOrCreate(['email'=>'admin@finflow.test'],['name'=>'Администратор','role'=>'admin','password'=>Hash::make('AdminFinance2026!')]);if(Account::where('user_id',$u->id)->exists())return;
 $ac=[];foreach([['Основная карта','card',4200000],['Наличные','cash',850000],['Накопления','savings',12500000]] as [$n,$t,$b])$ac[]=Account::create(['user_id'=>$u->id,'name'=>$n,'type'=>$t,'opening_balance_minor'=>$b]);
 $cs=[];foreach([['Зарплата','income','↗'],['Подработка','income','✦'],['Продукты','expense','◈'],['Транспорт','expense','↔'],['Кафе и рестораны','expense','☕'],['Дом','expense','⌂'],['Подписки','expense','▣'],['Покупки','expense','◇']] as [$n,$t,$i])$cs[]=Category::create(['user_id'=>$u->id,'name'=>$n,'type'=>$t,'icon'=>$i]);
 foreach([[0,9800000,'Зарплата за месяц'],[2,358000,'Продукты на неделю'],[4,124000,'Ужин с друзьями'],[3,65000,'Транспортная карта'],[6,89900,'Музыка и кино'],[5,420000,'Коммунальные услуги'],[7,269000,'Зимние покупки'],[1,1500000,'Дизайн лендинга'],[2,189000,'Супермаркет'],[4,56000,'Кофе и обед'],[3,42000,'Такси']] as $i=>[$cat,$amount,$note])Operation::create(['account_id'=>$ac[$i%2]->id,'category_id'=>$cs[$cat]->id,'amount_minor'=>$amount,'op_date'=>now()->subDays($i%min(now()->day,8))->toDateString(),'note'=>$note]);
 Transfer::create(['from_account_id'=>$ac[0]->id,'to_account_id'=>$ac[2]->id,'amount_minor'=>1500000,'op_date'=>now()->toDateString(),'note'=>'В накопления']);
 }
}
