<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    //
    // protected $fillable = ['product_id','member_id','quantity',] ;
    protected $guarded = [];

    public function product(){
        return $this->belongsTo(Product::class, 'product_id');
    }
    public function member(){
        return $this->belongsTo(Member::class, 'member_id');
    }
}
