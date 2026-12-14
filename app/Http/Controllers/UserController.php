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
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'status' => 401,
                'message' => 'Invalid credentials',
            ]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 200,
            'message' => 'Login successful',
            'access_token' => $token,
            'data' => $user,
        ]);
    }
}
