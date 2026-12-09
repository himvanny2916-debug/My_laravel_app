<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    function store(Request $request)
    { {
            $validated = $request->validate([
                'title' => ['required', 'max:255'],
                'body'  => ['required',],
                'image' => [
                    'required',
                    'image',
                    'mimes:jpeg,png,jpg,webp',
                    'max:2048',
                ],

            ]);
        }
        $part = $request->file('image')->store('image', 'public');
        //post data

        // $postId =  DB::table('posts')->insertGetId([
        //     'title' => $request->title,
        //     'body' => $request->body,
        //     'image' => $part,

        // ]);
        // $post = DB::table('posts')->where('id', $postId)->first();$
        $post = Post::create([
            'title' => $request->title,
            'body' => $request->body,
            'image' => $part,
        ]);
        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }
        return response()->json([
            'message' => 'Post created successfully',
            'data' => $post,
        ], 201);
    }
    // //get all data
    // public function index1(Request $request)
    // {
    //     $posts = DB::table('posts')->get();
    //     return response()->json([
    //         'post' => 'seccssfull',
    //         'data' => $posts,
    //         201
    //     ]);
    // }
    //get by id
    public function index(Request $request, $id)
    {
        // $posts = DB::table('posts')->where('id', $id)->first();
        // if (!$posts) {
        //     return response()->json([
        //         'message' => 'Post not found',
        //     ], 404);
        // }
        // $posts->comments = DB::table('comments')->where('post_id', $id)->get();
        // return response()->json([
        //     'message' => 'Post retrieved successfully',
        //     'data' => $posts,
        //     201
        // ]);

        $post = Post::findOrFail($id);
    if (!$post) {
        return response()->json([
            'message' => 'Post not found'
        ], 404);
    }

    return response()->json([
        'data' => $post

    ], 200);
    }
    // update data
    public function update(Request $request, $id)
    {
        $posts = DB::table('posts')->where('id', $id)->first();
        if (!$posts) {
            return response()->json([
                'message' => 'Post not found',
            ], 404);
        }

        DB::table('posts')->where('id', $id)->update([
            'title' => $request->title,
            'body' => $request->body,

        ]);
        $update = DB::table('posts')->find($id);
        return response()->json([
            'message' => 'Post updated successfully',
            'post'    => $update,
            201
        ]);
    }
    // delete data
    public function destroy(Request $request, $id)
    {
        $posts = DB::table('posts')->where('id', $id)->first();
        if (!$posts) {
            return response()->json([
                'message' => 'Post not found',
            ], 404);
        }
        DB::table('posts')->where('id', $id)->delete();

        return response()->json([
            'message' => 'Post deleted successfully',
            'deleted_post' => $posts
        ], 200);
    }
};
