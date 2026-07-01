<?php

namespace App\Http\Controllers;

use App\Models\Comments;
use App\Models\CommentsLike;
use Illuminate\Support\Facades\Auth;

class CommentsLikeController extends Controller
{
    public function toggle($comment_id)
    {
        $comment = Comments::findOrFail($comment_id);

        $like = CommentsLike::where('comment_id', $comment_id)
            ->where('user_id', Auth::id())
            ->first();

        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            CommentsLike::create([
                'comment_id' => $comment_id,
                'post_id' => $comment->post_id,
                'user_id' => Auth::id(),
            ]);

            $liked = true;
        }

        $likeCount = CommentsLike::where('comment_id', $comment_id)->count();

        return response()->json([
            'status' => true,
            'liked' => $liked,
            'like_count' => $likeCount,
        ]);
    }
}