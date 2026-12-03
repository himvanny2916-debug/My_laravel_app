<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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

        $postId =  DB::table('posts')->insertGetId([
            'title' => $request->title,
            'body' => $request->body,
            'image' => $part,

        ]);
        $post = DB::table('posts')->where('id', $postId)->get();

        return response()->json([
            'message' => 'Post created successfully',
            'data' => $post,
        ], 201);
    }
    //get all data
    public function index1(Request $request)
    {
        $posts = DB::table('posts')->get();
        return response()->json([
            'post' => 'seccssfull',
            'data' => $posts,
            201
        ]);
    }
    //get by id
    public function index(Request $request, $id)
    {
        $posts = DB::table('posts')->where('id', $id)->first();
        if (!$posts) {
            return response()->json([
                'messing' => 'get dat not found',
            ]);
        }
        return response()->json([
            'post' => 'seccssfull',
            'data' => $posts,
            201
        ]);
    }
    // update data
    public function update(Request $request, $id)
    {
        $posts = DB::table('posts')->where('id', $id)->first();
        if (!$posts) {
            return response()->json([
                'messing' => 'get dat not found',
            ]);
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
                'messing' => 'get dat not found',
            ]);
        }
        DB::table('posts')->where('id', $id)->delete();

        return response()->json([
            'message' => 'Post deleted successfully',
            'deleted_post' => $posts
        ], 200);
    }
    //Commente
    public function comment(Request $request, $post_id)
    {
        $request->validate([
            'text' => 'required|string|max:255',
        ]);


        $id = DB::table('comments')->insertGetId([
            'text'       => $request->text,
            'post_id'    => $post_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $posts = DB::table('posts')->get();
        $comments = DB::table('comments')->where('post_id', $post_id)->get();

        return response()->json([
            'message' => 'Comment added successfully',
            'Post'    => $posts,
            'comment'    => $comments,
        ], 201);
    }
};
