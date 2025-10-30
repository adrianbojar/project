<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function like(Post $post, Request $request)
{
    $user = $request->user();

    // Zapobiegaj wielokrotnym like'om
    if (! $post->likes()->where('user_id', $user->id)->exists()) {
        $post->likes()->attach($user->id);
    }

    return response()->json(['liked' => true]);
}
}
