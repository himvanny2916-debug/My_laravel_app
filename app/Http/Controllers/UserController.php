<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
class UserController extends Controller
{
     Public function register(Request $request)
    {
        $create = $request->validate([
                'name' => 'required',
                'email' => 'required|unique:users',
                'password' =>'required',
        ]);
        $post = User::create($create);
        if($post) {
            return response()->json([
                'status' => 200,
                'message' => 'User created successfully',
                'data' => $post
            ]);
        } else {
            return response()->json([
                'status' => 400,
                'message' => 'User not created',
            ]);
        }
    }
}
