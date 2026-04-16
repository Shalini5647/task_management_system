<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;



class AuthController extends Controller
{
    public function login(Request $request){
          //1. validation
           //we are checking the the email and password is correct or not
          
        $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);


        //2. Find user  //match the email
        $users=User::Where('email',$request->email)->first();


        
        //3. check password
       if(!$users || !Hash::check($request->password, $users->password))
        return response()->json([
       'message'=>'Invalid credentials'
       ],401);

       return response ()->json([
        'message'=>'Login succefully',
        'user'=>'$users'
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

