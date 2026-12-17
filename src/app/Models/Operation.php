<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Operation extends Model {protected $guarded=['id']; public function account(){return $this->belongsTo(Account::class);} public function category(){return $this->belongsTo(Category::class);} }