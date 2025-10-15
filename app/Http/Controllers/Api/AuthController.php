<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function signup(Request $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
        ]);
        $token = JWTAuth::fromUser($user);
        return response()->json([
            'token' => $token,
            'message' => 'signup success'
        ], 201);
    }
    public function login(Request $request)
    {
        $userdata = $request->only('email', 'password');
        if (!$token = JWTAuth::attempt($userdata)) {
            return response()->json(['error' => 'invalid password'], 401);
        }
        return response()->json([
            'token' => $token,
            'user' => auth()->user()
        ]);
    }
    public function profile()
    {
        return response()->json([
            'your are in profile page'
        ]);
    }
    public function logout()
    {
        Auth::logout();
        return response()->json([
            'yoou are logut out now'
        ]);
    }
}
