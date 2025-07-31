<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Invoice;
use App\Models\Member;
use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class AdminController extends Controller
{
    //
    public function dash(){
        $data['member'] = Member::orderByDesc('created_at')->get();
        $data['admin'] = Admin::orderByDesc('created_at')->get();
        return view("admin.dashboard", $data);
    }
    public function prod(){
        $data['product'] = Product::orderByDesc('created_at')->get();
        return view("admin.product",$data);
    }
    public function cat(){
        $data['category'] = Category::orderByDesc('created_at')->get();
        return view("admin.category", $data);
    }
    public function addAdmin(){
        return view("admin.addAdmin");
    }
    public function editAdmin(String $id){
        $id = $this->decryptId($id);

        $data['admin'] = Admin::findOrFail($id);
        return view("admin.editAdmin", $data);
    }
    public function plsAdmin(Request $request){
        $validate = $request->validate([
            'name' => 'required|max:30',
            'phone' => 'required|numeric',
            'image' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:5048',
            'ktp' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:5048',
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $user = User::Create([
            'name' => $request->name,
            'email' => $request->email,
            'level' => "admin",
            'password' => bcrypt($request->password),
        ]);
        if($request->hasFile('image')){
            $image = $request->file('image');
            $fileFoto = time()."-".$image->getClientOriginalExtension();
            $image->storeAs('img-admin/', $fileFoto);
            $request['image'] = $fileFoto;
        }
        if($request->hasFile('ktp')){
            $image = $request->file('ktp');
            $fileKtp = time()."-".$image->getClientOriginalExtension();
            $image->storeAs('ktp-admin/', $fileKtp);
            $request['ktp'] = $fileKtp;
        }
        Admin::Create([
            'name' => $request->name,
            'phone' => $request->phone,
            'image' => $fileFoto,
            'ktp' => $fileKtp,
            'users_id' => $user->id,
        ]);
        return redirect()->route('login.admin')->with('success', 'Register success');
    }
    public function postAdmin(Request $request, String $id){
        $id = $this->decryptId($id);

        $validate = $request->validate([
            'image' => 'image|nullable|max:5084',
            'name' => 'required|string',
            'phone' => 'required|numeric|min:0',
        ]);

        $admin = Admin::findOrFail($id);

        $fileFoto = $admin->image;
        if($request->hasFile('image')){
            $image = $request->file('image');
            $fileFoto = time()."-".$image->getClientOriginalExtension();
            $image->storeAs('img-admin/', $fileFoto);

            $request['image'] = $fileFoto;
        }
        $admin->update([
            'image' => $fileFoto,
            'name' => $request->name,
            'phone' => $request->phone
        ]);

        return redirect()->route('adm')->with('success', 'Profile di edit');
    }
    private function decryptId($id){
        try{
            return Crypt::decrypt($id);
        }catch(DecryptException $e){
            abort(404);
        }
    }
}
