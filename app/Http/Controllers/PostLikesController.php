<?php

namespace App\Http\Controllers;

use App\Models\PostLikes;
use Illuminate\Support\Facades\Auth;

class PostLikesController extends Controller
{
    public function GetLikes($post_id)
    {
        $like = PostLikes::where('post_id', $post_id)
            ->where('user_id', Auth::id())
            ->first();

        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            PostLikes::create([
                'post_id' => $post_id,
                'user_id' => Auth::id(),
            ]);

            $liked = true;
        }

        $likeCount = PostLikes::where('post_id', $post_id)->count();

        return response()->json([
            'status' => true,
            'liked' => $liked,
            'like_count' => $likeCount,
        ]);
    }
}