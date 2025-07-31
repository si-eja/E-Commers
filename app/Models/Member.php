<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    //
    use HasFactory;
    protected $fillable = ['name', 'address','phone','image','users_id','created_at','updated_at','id'];
    protected $guarded = [];

    public function user(){
        return $this->belongsTo(User::class, 'users_id');
    }
    public function cart(){
        return $this->hasMany(Cart::class, 'member_id');
    }
}
