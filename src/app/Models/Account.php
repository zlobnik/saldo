<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Account extends Model {protected $guarded=['id']; public function operations(){return $this->hasMany(Operation::class);} public function user(){return $this->belongsTo(User::class);} }