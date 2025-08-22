<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function login(){
        return view('login');
    }

    public function register(){
        return view('registration');
    }
     public function userdashboard(){
        return view('userdashbord');
    }
     public function admindashboard(){
        return view('admindashboard');
    }

    public function logincheck(Request $request){
          $credential =  $request->validate([
            'email'=>'required|email',
            'password'=>'required|min:3',
        ]);

        if(Auth::attempt($credential)){
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' =>"Invalid credentials please try again"
        ]);
    }

    public function registercheck(Request $request){
        //validate fields
       $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:3|confirmed',
        ]);
             //create user
        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
        ]);
        Auth::login($user);

        return redirect()->route('login')->with('success', 'Registration Successfull. please login');


    }

    public function goDashboard(){
        if(Auth::check() && Auth::user()->usertype == 'admin')
            return view('admindashboard');
        else if(Auth::check() && Auth::user()->usertype == 'user'){
            return view('userdashbord');
        }
    }

  public function logout(Request $request)
{
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login')->with('success', 'You have been logged out.');
}



}
