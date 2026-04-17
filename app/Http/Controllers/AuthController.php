<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;



class AuthController extends Controller
{
    public function login(Request $request){
           
        $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);

        $users = User::Where('email', $request->email)->first();


       if(!$users || !Hash::check($request->password, $users->password))
        return response()->json([
       'message'=>'Invalid credentials'
       ], 401);

       $token = $users->createToken('api-token')->plainTextToken;
       return response ()->json([
        'message'=>'Login succefully',
        'token'=>$token,
        'user'=>$users
      ]);



    }

    public function register(Request $request)
    {
    $request->validate([
        'name'=>'required',
        'email'=>'required|email|unique:users',
        'password'=>'required|min:6'
    ]);

    $user = User::create([
        'name'=>$request->name,
        'email'=>$request->email,
        'password'=>Hash::make($request->password),
    ]);

    return response()->json([
        'message'=>'User registered Successfully',
        'user'=> $user
    ]);
}

    public function logout(){
   return response()->json([
    'message'=>'Logout successfully'
    
     ]);
    }
}

