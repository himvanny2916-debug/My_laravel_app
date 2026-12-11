<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller
{
     public function register(Request $request)
    {
        $validated = $request->validate([
                'name' => 'required|string',
                'email' => 'required|email|unique:users',
                'password' => 'required|string|',
        ]);

      $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);
        $token = $user->createToken('auth_token')->plainTextToken;
        if($user) {
            return response()->json([
                'status' => 200,
                'message' => 'User created successfully',
                'assess_token' => $token,
                'data' => $user,
            ]);
        } else {
            return response()->json([
                'status' => 400,
                'message' => 'User not created',
            ]);
        }
    }
    //get all users
    public function index()
    {
        $users = User::all();
        return response()->json([
            'status' => 200,
            'message' => 'Users retrieved successfully',
            'data' => $users
        ]);
    }
}
