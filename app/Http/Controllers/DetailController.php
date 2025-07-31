<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class DetailController extends Controller
{
    //
    public function index(String $id){
        $data['product'] = Product::find($id );
        $data['other'] = Product::where('id', '!=', $id)->limit(5)->get();

        return view("detail", $data);
    }
}
