<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    //
    public function index(String $id){
        try{
            $id = Crypt::decrypt($id);
        }catch (DecryptException $e){
            return redirect()->back();
        }
        $data['product'] = Product::find($id);
        $data['other'] = Product::where('id', '!=', $id)->limit(5)->get();

        return view('detail', $data);
    }
    public function prodCreate(){
        $data["category"] = Category::all();
        return view("admin.prodcreate", $data);
    }
    public function prodStore(Request $request){
        $validate = $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric|min:0',
            'description' => 'required',
            'image' => 'image|max:3072|mimes:png,jpg,jpeg,webp,svg',
            'category_id' => 'required',
        ]);
        $image = $request->file('image');
        $fileName = time()."-".$request->name.".".$image->getClientOriginalExtension();
        $image->storeAs('img-product/'. $fileName);

        $validate['image'] = $fileName;
        Product::create($validate);

        return redirect('/admin/product')->with('success', 'Produk telah ditambahkan');
    }
    public function prodDelete(String $id){
        $id = $this->decryptId($id);

        $product = Product::find($id);
        if(Storage::exists('img-product/'. $product->image)){
            Storage::delete(['img-product/'. $product->image]);
        }
        $product->delete();

        return redirect()->back()->with('success', 'Produk terhapus');
    }
    public function prodEdit(String $id){
        $id = $this->decryptId($id);

        $data['product'] = Product::findOrFail($id);
        $data['category'] = Category::all();
        return view('admin.prodedit', $data);
    }
    public function prodUpdate(Request $request, String $id){
        $id = $this->decryptId($id);

        $validate = $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric|min:0',
            'description' => 'required',
            'image' => 'image|max:3072|mimes:png,jpg,jpeg,webp,svg',
            'category_id' => 'required',
        ]);
        $product = Product::find($id);

        if($request->hasFile('image')){
            if(Storage::exists('img-product/'. $product->image)){
                Storage::delete('img-product/'. $product->image);
            }

            $image = $request->file('image');
            $fileName = time()."-".$request->name.".".$image->getClientOriginalExtension();
            $image->storeAs('img-product/'. $fileName);
            $validate['image'] = $fileName;
        }
        $product->update($validate);
        return redirect('/admin/product')->with('success', 'Produk telah terupdate');
    }
    private function decryptId($id){
        try{
            return Crypt::decrypt($id);
        }catch(DecryptException $e){
            abort(404);
        }
    }
    public function prod(){
        $data['product'] = Product::orderByDesc('created_at')->get();
        return view("product",$data);
    }
}
