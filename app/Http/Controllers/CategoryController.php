<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class CategoryController extends Controller
{
    //
    public function catCreate(){
        return view("admin.catcreate");
    }
    public function catStore(Request $request){
        $validate = $request->validate([
            'name' =>'required|string',
        ]); 
        Category::create($validate);
        return redirect('/admin/category')->with('success', 'Kategori telah ditambahkan');
    }
    public function catEdit(String $id){
        $id = $this->decryptId($id);

        $data['category'] = Category::findOrFail($id);
        return view("admin.catedit", $data);
    }
    public function catUpdate(Request $request, String $id){
        $id = $this->decryptId($id); 

        $validate = $request->validate([
            'name' => 'required|string',
        ]);
        $category = Category::find($id);
        $category->update($validate);

        return redirect('/admin/category')->with('success', 'Kategori telah diubah');
    }
    public function catDelete(String $id){
        $id = $this->decryptId($id);

        $category = Category::find($id);
        $category->delete();

        return redirect()->back()->with('success', 'Kategori terhapus');
    }
    private function decryptId($id){
        try{
            return Crypt::decrypt($id);
        }catch(DecryptException $e){
            abort(404);
        }
    }
}
