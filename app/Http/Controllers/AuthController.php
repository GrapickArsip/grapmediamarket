<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function loginForm(){ return view('auth.login'); }
    public function registerForm(){ return view('auth.register'); }
    public function register(Request $request){
        $data=$request->validate(['name'=>'required|string|max:255','email'=>'required|email|unique:users,email','phone'=>'nullable|string|max:20','password'=>'required|string|min:8|confirmed']);
        $data['password']=Hash::make($data['password']); $data['role']='customer';
        Auth::login(User::create($data));
        $request->session()->regenerate();
        return redirect()->route('customer.dashboard');
    }
    public function login(Request $request){
        $credentials=$request->validate(['email'=>'required|email','password'=>'required']);
        if(Auth::attempt($credentials,$request->boolean('remember'))){ $request->session()->regenerate(); return redirect()->intended(Auth::user()->role==='admin'?route('admin.dashboard'):route('customer.dashboard')); }
        return back()->withErrors(['email'=>'Email atau password salah'])->onlyInput('email');
    }
    public function logout(Request $request){ Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect('/'); }
}
