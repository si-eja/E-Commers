<?php

namespace App\Http\Controllers;

use App\Models\AddressMember;
use App\Models\Member;
use App\Models\User;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    //
    public function editMember(String $id){
        $id = $this->decryptId($id);

        $data['member'] = Member::findOrFail($id);
        return view('editprofile', $data);
    }
    public function registerMember(){
        return view('register');
    }
    public function regMember(Request $request){
        $validate = $request->validate([
            'image' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:5048',
            'name' => 'required|max:30',
            'address' => 'required',
            'phone' => 'required|numeric',
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $user = User::Create([
            'name' => $request->name,
            'email' => $request->email,
            'level' => "member",
            'password' => bcrypt($request->password),
        ]);
        if($request->hasFile('image')){
            $image = $request->file('image');
            $fileName = time()."-".$request->name."-".$image->getClientOriginalExtension();
            $image->storeAs('img-member/', $fileName);
            $request['image'] = $fileName;
        }
        Member::Create([
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $request->phone,
            'image' => $fileName,
            'users_id' => $user->id,
        ]);
        return redirect()->route('login')->with('success', 'Register success');
    }
    public function postMember(Request $request, String $id){
        $id = $this->decryptId($id);

        $validate = $request->validate([
            'image' => 'image|nullable|max:5084',
            'name' => 'required|string',
            'address' => 'required|string',
            'phone' => 'required|numeric|min:0',
        ]);

        $member = Member::findOrFail($id);

        $fileName = $member->image;
        
        if($request->hasFile('image')){
            $image = $request->file('image');
            $fileName = time()."-".$image->getClientOriginalExtension();
            $image->storeAs('img-member/', $fileName);

            $request['image'] = $fileName;
        }
        $member->update([
            'image' => $fileName,
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $request->phone
        ]);

        return redirect()->route('home')->with('success', 'Profile di edit');
    }
    private function decryptId($id){
        try{
            return Crypt::decrypt($id);
        }catch(DecryptException $e){
            abort(404);
        }
    }
}
