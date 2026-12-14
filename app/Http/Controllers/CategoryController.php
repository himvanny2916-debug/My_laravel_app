<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\categories;
class CategoryController extends Controller
{
    function store(Request $request)
    {
     $post = categories::create([
        'name' => $request->name,
        'slug' => $request->slug,
     ]);
       return response()->json([
            'message' => 'Category created successfully',
            'data' => $post,
        ], 201);
    }
}
