<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class NavBarController extends Controller
{
    public function search(Request $request)
    {
        $searchTerm = trim($request->input('search', ''));

        if ($searchTerm === '') {
            return response()->json([
                'users' => [],
                'posts' => [],
            ]);
        }

        $users = User::where('name', 'like', '%' . $searchTerm . '%')
            ->get();

        $posts = Post::with(['user', 'images', 'comments'])
            ->withCount(['likes', 'comments'])
            ->where(function ($query) use ($searchTerm) {
                $query->where('captions', 'like', '%' . $searchTerm . '%')
                    ->orWhereHas('comments', function ($commentQuery) use ($searchTerm) {
                        $commentQuery->where('comments', 'like', '%' . $searchTerm . '%');
                    });
            })
            ->latest()
            ->get();

        return response()->json([
            'users' => $users,
            'posts' => $posts,
        ]);
    }

    public function showSearchResults(Request $request)
    {
        $searchTerm = trim($request->input('search', ''));

        if ($searchTerm === '') {
            return view('searchresults', [
                'users' => collect(),
                'posts' => collect(),
                'searchTerm' => $searchTerm,
            ]);
        }

        $users = User::where('name', 'like', '%' . $searchTerm . '%')
            ->get();

        $posts = Post::with(['user', 'images', 'comments'])
            ->withCount(['likes', 'comments'])
            ->where(function ($query) use ($searchTerm) {
                $query->where('captions', 'like', '%' . $searchTerm . '%')
                    ->orWhereHas('comments', function ($commentQuery) use ($searchTerm) {
                        $commentQuery->where('comments', 'like', '%' . $searchTerm . '%');
                    });
            })
            ->latest()
            ->get();

        return view('searchresults', [
            'users' => $users,
            'posts' => $posts,
            'searchTerm' => $searchTerm,
        ]);
    }
    public function showSettings()
    {
        return view('settings');
    }
     public function Explore()
    {
        return view('explore');
    }public function reels()
    {
        return view('reels');
    }
}