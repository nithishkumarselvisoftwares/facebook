<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PostViews;
class PostViewsController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'post_id' => 'required|exists:posts,id',
        ]);

        $postView = new PostViews();
        $postView->post_id = $request->post_id;
        $postView->user_id = auth()->id();
        $postView->save();

        return response()->json(['message' => 'Post view recorded successfully.']);
    }
}
