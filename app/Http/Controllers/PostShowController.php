<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;

class PostShowController extends Controller
{
    public function __invoke(Post $post)
    {
        // Eager-load relations needed on the page
        $post->load([
            'category',
            'comments.user:id,name,email', // author info for each comment
        ]);

        // Sort comments newest-first for display
        $comments = $post->comments->sortByDesc('created_at')->values();

        // Related, popular, categories (as before)
        $related = Post::with('category')
            ->where('id', '!=', $post->id)
            ->when($post->category_id, fn ($q) => $q->where('category_id', $post->category_id))
            ->latest()->take(2)->get();

        $popular = Post::latest()->take(3)->get();

        $categories = Category::withCount('posts')
            ->orderBy('name')
            ->get();

        return view('blog.show', [
            'post'       => $post,
            'related'    => $related,
            'popular'    => $popular,
            'categories' => $categories,
            'comments'   => $comments,
        ]);
    }
}
