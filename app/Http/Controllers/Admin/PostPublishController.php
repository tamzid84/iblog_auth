<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;

class PostPublishController extends Controller
{
    public function publish(Post $post): RedirectResponse
    {
        $post->update(['status' => 'published', 'published_at' => now()]);
        return back()->with('success', 'Post published.');
    }

    public function unpublish(Post $post): RedirectResponse
    {
        $post->update(['status' => 'draft', 'published_at' => null]);
        return back()->with('success', 'Post moved to draft.');
    }
}
