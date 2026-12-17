<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Transfer extends Model {protected $guarded=['id']; public function from(){return $this->belongsTo(Account::class,'from_account_id');} public function to(){return $this->belongsTo(Account::class,'to_account_id');} }