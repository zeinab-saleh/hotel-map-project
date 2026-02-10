<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    // REGISTER
    public function register(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|confirmed|min:5'
        ]);

        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password)
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status'=>true,
            'token'=>$token
        ]);
    }

    // LOGIN
    public function login(Request $request)
    {
        if(!Auth::attempt($request->only('email','password')))
            return response()->json(['status'=>false,'message'=>'Invalid login'],401);

        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status'=>true,
            'token'=>$token
        ]);
    }

    // USER (للتحقق)
    public function user(Request $request)
    {
        return response()->json($request->user());
    }
}
