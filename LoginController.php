<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

use function Laravel\Prompts\password;

class LoginController extends Controller
{
    function login (){
        return view('login');
    }
    function register (){
        return view('register');
    }
     function loginPost (Request $request){
        $request -> validate([
            'email' => 'required',
            'password' => 'required'
        ]);
        $credentials = $request->only('email','password');
        if(Auth::attempt($credentials)){
            return redirect()->intended(route('home'))->with("success", "Login successfully");
        }
        return redirect(route('login'))->withErrors("Invalid data");
    }
function registerPost (Request $request){
     $request -> validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required'
    ]);
    $data = [
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ];

    $user = User::create($data);

if(!$user){
            return redirect(route('register'))->withErrors("Invalid data");

}
            return redirect()->intended(route('login'))->with("success", "Successfully registered");

}
function logout(){
    Session::flush();
        Auth::logout();
        return redirect()->intended(route('login'));
    }

}