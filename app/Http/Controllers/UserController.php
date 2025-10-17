<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserLoginRequest;
use App\Http\Requests\UserRequest;
use App\Http\Resources\UserResources;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function register(UserRequest $request) {
        try {
            $user = $request->validated();

            $regisUser = User::create([
                "name"=> $user["name"],
                "email"=> $user["email"],
                "password" => Hash::make($user["password"]),
            ]);

            return new UserResources(true, "Account Register Successfully", $regisUser);
        } catch (\Exception $e) {
            return new UserResources(false, $e->getMessage(), null);
        }
    }

    public function login(UserLoginRequest $request) {
        try {
            $request->validated();

            if (!Auth::attempt($request->only('email','password'))) {
                return new UserResources(false, "Invalid Credentials", null);
            }
            $token = Auth::user()->createToken('API Token')->plainTextToken;

            return new UserResources(true, "User Login Successfully", $token);   
        } catch (\Exception $e) {
            return new UserResources(false, $e->getMessage(), null);
        }
    }

    public function logout(Request $request) {
        try {
            $request->user()->tokens()->delete();
            return new UserResources(true, "Logout Success", null);
        } catch (\Exception $e) {
            return new UserResources(false, $e->getMessage(), null);
        }
    }
}
