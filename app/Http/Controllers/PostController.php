<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Storage;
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

            // Stores image in storage/app/public/posts
            $imagePath = $image->store('posts', 'public');

            // Full browser URL
            $imageUrl = asset('storage/' . $imagePath);

            PostImage::create([
                'post_id' => $post->id,
                'file_path' => $imageUrl,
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
    public function destroy($post_id)
    {
        $post = Post::findOrFail($post_id);

        if ($post->user_id !== Auth::id()) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized action',
            ], 403);
        }

        $post->delete();

        return response()->json([
            'status' => true,
            'message' => 'Post deleted successfully',
        ]);
    }
    public function update(Request $request, $post_id)
    {
        $post = Post::with('images')->findOrFail($post_id);

        if ($post->user_id !== Auth::id()) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized action',
            ], 403);
        }

        $request->validate([
            'captions' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $post->captions = $request->captions;
        $post->save();

        if ($request->hasFile('image')) {
            $image = $request->file('image');

            $imagePath = $image->store('posts', 'public');

            $imageUrl = asset('storage/' . $imagePath);

            PostImage::create([
                'post_id' => $post->id,
                'file_path' => $imageUrl,
                'file_type' => $image->getClientOriginalExtension(),
            ]);
        }

        $post->load('images');

        $imageUrl = null;

        if ($post->images->first()) {
            $imageUrl = asset('storage/' . $post->images->first()->file_path);
        }

        return response()->json([
            'status' => true,
            'message' => 'Post updated successfully',
            'post_id' => $post->id,
            'captions' => $post->captions,
            'image_url' => $imageUrl,
        ]);
    }
}