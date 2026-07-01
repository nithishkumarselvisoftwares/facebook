<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'captions' => 'nullable|required_without:image|string',
            'image' => 'nullable|required_without:captions|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $post = Post::create([
            'user_id' => Auth::id(),
            'captions' => $request->captions,
            'status' => 'Active',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');

            $imagePath = $image->store('posts', 'public');

            PostImage::create([
                'post_id' => $post->id,
                'file_path' => $imagePath,
                'file_type' => $image->getClientOriginalExtension(),
            ]);
        }

        $post = Post::with(['user', 'images'])
            ->withCount(['likes', 'comments', 'shares'])
            ->findOrFail($post->id);

        return response()->json([
            'status' => true,
            'message' => 'Post created successfully',
            'post_html' => view('components.post-card', [
                'post' => $post,
            ])->render(),
            'comments_window_html' => view('components.comments-window', [
                'post' => $post,
            ])->render(),
        ]);
    }

    public function showSinglePost($post_id)
    {
        $post = Post::with([
                'user',
                'images',
                'comments.user',
            ])
            ->withCount(['likes', 'comments', 'shares'])
            ->findOrFail($post_id);

        return view('posts.show', [
            'post' => $post,
        ]);
    }
}