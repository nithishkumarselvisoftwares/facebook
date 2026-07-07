<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function showProfile()
    {
        $user = Auth::user();

        $posts = Post::with(['user', 'images'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('profile', [
            'user' => $user,
            'posts' => $posts,
        ]);
    }
}