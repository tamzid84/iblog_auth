<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use App\Models\User;
use App\Models\Comment;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'posts' => Post::count(),
            'posts_published' => Post::where('status','published')->count(),
            'categories' => Category::count(),
            'users' => User::count(),
            'comments' => class_exists(Comment::class) ? Comment::count() : 0,
        ];

        $latestPosts = Post::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats','latestPosts'));
    }
}
