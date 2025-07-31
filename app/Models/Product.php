<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    protected $fillable = ['name', 'price', 'description', 'image', 'create_at', 'update_at', 'category_id', 'id'];
    protected $guarded = [];
    public function category(){
        return $this->belongsTo(Category::class, 'category_id');
    }
    public function cart(){
        return $this->hasMany(Cart::class,'member_id');
    }
}
