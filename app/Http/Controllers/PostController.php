<?php

namespace App\Http\Controllers;

use App\Models\Post;

class PostController extends Controller
{
    public function show(string $slug)
    {
        $post = Post::where('slug', $slug)
            ->whereNotNull('published_at')
            ->firstOrFail();

        return view('posts.show', compact('post'));
    }
}
