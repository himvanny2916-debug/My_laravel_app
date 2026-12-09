<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function storeComment(Request $request, $post_id)
    {
        // $validated = $request->validate([
        //     'post_id' => ['required'],
        //     'text' => ['required', 'max:255'],
        // ]);

        // $commentId = DB::table('comments')->insertGetId([
        //     'post_id' => $request->post_id,
        //     'text' => $request->text,
        // ]);

        // $comment = DB::table('comments')->where('id', $commentId)->first();

        // return response()->json([
        //     'message' => 'Comment created successfully',
        //     'data' => $comment,
        // ], 201);


    $validated = $request->validate([
        'text' => 'required|string|max:1000',
    ]);

    $post = Post::findOrFail($post_id);

    $comment = $post->comments()->create([
        'text' => $validated['text'],
    ]);

    return response()->json([
        'message' => 'Comment created successfully',
        'data' => $comment,
    ], 201);

    }
}
