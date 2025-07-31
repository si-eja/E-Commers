<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class UserController extends Controller
{
    //
    public function loginAdmin(){
        return view('admin.admlogin');
    }
    public function loginMember(){
        return view('login');
    }
    public function authMember(Request $request){
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        if(Auth::attempt($credentials)){
            return redirect()->intended('/');
        }
        return redirect()->back()->with('loginError', 'Login failed');
    }
    public function authAdmin(Request $request){
        $credentials = $request->validate([
            'email' =>'required|email',
            'password' =>'required',
        ]);
        if(Auth::attempt($credentials)){
            return redirect()->intended('/admin');
        }
        return redirect()->back()->with('loginError', 'Login failed');
    }
    public function logMember(){
        Auth::logout();
        return redirect('/login');
    }
    public function logAdmin(){
        Auth::logout();
        return redirect('/admin/login');
    }
}
