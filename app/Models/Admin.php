<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    //
    protected $fillable = [
        'name',
        'phone',
        'image',
        'ktp',
        'users_id',
        'created_at',
        'updated_at',
        'id'
    ];
    public function user(){
        return $this->belongsTo(User::class, 'users_id');
    }
}
