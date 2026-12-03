<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class CommentController extends Controller
{
    public function storeComment(Request $request )
    {
        $validated = $request->validate([
            'post_id' => ['required'],
            'text' => ['required', 'max:255'],
        ]);

        $commentId = DB::table('comments')->insertGetId([
            'post_id' => $request->post_id,
            'text' => $request->text,
        ]);

        $comment = DB::table('comments')->where('id', $commentId)->first();

        return response()->json([
            'message' => 'Comment created successfully',
            'data' => $comment,
        ], 201);
    }
}
