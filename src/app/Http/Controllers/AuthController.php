<?php
namespace App\Http\Controllers;
use App\Models\{User,Account,Category};use App\Services\Ledger;use Illuminate\Http\Request;use Illuminate\Support\Facades\{Auth,Hash,DB};use Illuminate\Validation\Rules\Password;
class AuthController extends Controller {
 public function login(Request $r){$d=$r->validate(['email'=>'required|email','password'=>'required|string']);if(!Auth::attempt($d))return back()->withErrors(['email'=>'Неверная почта или пароль.'])->onlyInput('email');$r->session()->regenerate();Ledger::audit('login');return redirect('/');}
 public function register(Request $r){$d=$r->validate(['name'=>'required|string|max:80','email'=>'required|email|max:255|unique:users','password'=>['required','confirmed',Password::min(10)->letters()->numbers()]]);$u=DB::transaction(function()use($d){$u=User::create(['name'=>$d['name'],'email'=>$d['email'],'password'=>Hash::make($d['password'])]);Account::create(['user_id'=>$u->id,'name'=>'Основной счёт','type'=>'card','opening_balance_minor'=>0]);foreach([['Зарплата','income','↗'],['Продукты','expense','◈'],['Транспорт','expense','↔'],['Другое','expense','•']] as [$n,$t,$i])Category::create(['user_id'=>$u->id,'name'=>$n,'type'=>$t,'icon'=>$i]);return $u;});Auth::login($u);$r->session()->regenerate();Ledger::audit('register');return redirect('/');}
 public function logout(Request $r){Ledger::audit('logout');Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();return redirect('/login');}
}
