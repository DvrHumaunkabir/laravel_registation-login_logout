<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;

class LoginController extends Controller
{
    public function show(){
        return view('auth.login');
    }


    public function store(Request $request){

$request->validate([
   'email' =>'required|email|exists:users,email',
   'password' => 'required',
]);

$user =User::where('email',$request->email)->first();
if(!$user || !password_verify($request->input('password'),$user->password)){
return back()->withErrors(['email'=> 'Not match password']);
}
 Auth::login($user,$request->boolean('remember'));

return redirect()->to('/dashboard');
    }
}
