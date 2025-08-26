<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use phpDocumentor\Reflection\DocBlock\Tags\Uses;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class RegisterController extends Controller
{
    public function show(){
        return view('auth.register');
    }

    public function store(Request $request){
     
   $request->validate([
 'name'=>'required|min:3',
 'email' => 'required|email|unique:users',
 'password'=> 'required|confirmed'
   ]);
$user=User::create([
  'name' => $request->input('name'),
  'email' => $request->input('email'),
  'password' => $request->input('password'),
  //'password' => Hash::make($request->input('password')),
 ]);

 auth()->login($user,true);
return redirect()->route('dashboard');





    }
}
