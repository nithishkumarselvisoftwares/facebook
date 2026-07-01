<?php

namespace App\Http\Controllers;

use App\Models\Comments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentsController extends Controller
{
    public function GetComment(Request $request, $post_id)
    {
        $request->validate([
            'comments' => 'required|string|max:1000',
        ]);

        $comment = Comments::create([
            'post_id' => $post_id,
            'user_id' => Auth::id(),
            'comments' => $request->comments,
        ]);

        $comment = Comments::with('user')
            ->withCount('likes')
            ->withExists([
                'likes as liked_by_me' => function ($query) {
                    $query->where('user_id', Auth::id());
                }
            ])
            ->findOrFail($comment->id);

        $commentCount = Comments::where('post_id', $post_id)->count();

        return response()->json([
            'status' => true,
            'message' => 'Comment added successfully',
            'comment_count' => $commentCount,
            'comment_html' => view('components.comment-item', [
                'comment' => $comment,
            ])->render(),
        ]);
    }
}