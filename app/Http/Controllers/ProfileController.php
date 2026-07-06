<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function showProfile(Request $request)
    {
        $user = \App\Models\User::findOrFail($request->user);
        $posts = $user->posts()->with(['images', 'comments'])->get();
        return view('profile', ['user' => $user, 'posts' => $posts]);
    }
}
