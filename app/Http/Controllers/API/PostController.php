<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\CommentsLike;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\PostLikes;
use App\Models\PostShares;
use App\Models\Comments;
use Illuminate\Support\Facades\Auth;
use App\Models\PostImage;

class PostController extends Controller
{
    // Retrieving Post Data
    public function PostData(Request $request)
    {

        $post = Post::with('user', 'images', 'likes', 'shares', 'comments')->get();
        $post->map(function ($item) {
            $item->created_at_human = $item->created_at->diffForHumans();
            return $item;
        });

        return response()->json([

            'status' => true,
            'message' => 'Post Data Retrieved Successfully',
            'errors' => null,
            'data' => [
                'post' => $post,
            ],
        ], 200);
    }
    // Getting User Data
    public function GetPostData(Request $request)
    {
        $request->validate([
            'captions' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            // optional fields
            'comments' => 'nullable|string|max:1000',
            'like' => 'nullable|boolean',
            'share' => 'nullable|boolean',
        ]);

        $userId = Auth::id();

        if (!$userId) {
            return response()->json([
                'status' => false,
                'message' => 'User not logged in',
                'errors' => 'Unauthorized',
                'data' => null,
            ], 401);
        }

        if (!$request->captions && !$request->hasFile('image')) {
            return response()->json([
                'status' => false,
                'message' => 'Caption or image is required',
                'errors' => [
                    'post' => ['Please write something or upload an image.']
                ],
                'data' => null,
            ], 422);
        }

        $post = Post::create([
            'user_id' => $userId,
            'captions' => $request->captions,
            'status' => 'Active',
        ]);


        $postImage = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image');

            $imagePath = $image->store('posts', 'public');

            $postImage = PostImage::create([
                'post_id' => $post->id,
                'file_path' => $imagePath,
                'file_type' => $image->getClientOriginalExtension(),
            ]);
        }

        if ($request->boolean('like')) {
            PostLikes::firstOrCreate([
                'post_id' => $post->id,
                'user_id' => $userId,
            ]);
        }


        $comment = null;

        if ($request->filled('comments')) {
            $comment = Comments::create([
                'post_id' => $post->id,
                'user_id' => $userId,
                'comments' => $request->comments,
            ]);
        }


        if ($request->boolean('share')) {
            PostShares::firstOrCreate([
                'post_id' => $post->id,
                'user_id' => $userId,
            ]);
        }


        $postlikecount = PostLikes::where('post_id', $post->id)->count();

        $postsharecount = PostShares::where('post_id', $post->id)->count();

        $postcommentcount = Comments::where('post_id', $post->id)->count();

        $postcomments = Comments::where('post_id', $post->id)
            ->with('user')
            ->latest()
            ->get();

        $commentIds = Comments::where('post_id', $post->id)->pluck('id');

        $postCommentLikeCount = CommentsLike::whereIn('comment_id', $commentIds)->count();

        return response()->json([
            'status' => true,
            'message' => 'Post created successfully',
            'errors' => null,
            'data' => [
                'post' => $post,
                'image' => $postImage,

                'likes' => $postlikecount,
                'shares' => $postsharecount,
                'comments' => $postcommentcount,

                'comment_data' => $postcomments,
                'comment_like_count' => $postCommentLikeCount,
            ],
        ], 201);
    }

}