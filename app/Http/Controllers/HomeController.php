<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    public function index(){
        $date['category'] = Category::all();
        $date['product'] = Product::take(5)->get();
        $date['new'] = Product::latest()->take(7)->get();
        return view("home", $date);
    }
    public function product(){
        $prod['newProd'] = Product::latest()->take(4)->get();
        $prod['cheapProd'] = Product::orderByRaw('price')->take(5)->get();
        $prod['product'] = Product::take(5)->get();
        return view("product" ,$prod);
    }
    public function search(Request $request){
        $prod['keyword'] = $request->input('keyword');
        $prod['product'] = Product::with('category')
            ->where('name', 'like', '%'.$prod['keyword'].'%')
            ->get();
        $prod['cheapProd'] = Product::orderByRaw('price')->take(5)->get();
        $prod['prod'] = Product::take(5)->get();
        return view("search", $prod);
    }
}
