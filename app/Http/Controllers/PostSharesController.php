<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostShares;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostSharesController extends Controller
{
    public function GetShare(Request $request, $post_id)
    {
        $post = Post::findOrFail($post_id);

        $share = PostShares::firstOrCreate(
            [
                'post_id' => $post->id,
                'user_id' => Auth::id(),
            ],
            [
                'shared_caption' => $request->shared_caption,
            ]
        );

        $shareLink = route('posts.show', $post->id);

        $shareCount = PostShares::where('post_id', $post->id)->count();

        return response()->json([
            'status' => true,
            'already_shared' => ! $share->wasRecentlyCreated,
            'message' => $share->wasRecentlyCreated
                ? 'Share link copied successfully'
                : 'You already shared this post',
            'share_link' => $shareLink,
            'share_count' => $shareCount,
        ]);
    }
}