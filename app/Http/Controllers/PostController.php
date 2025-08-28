<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;
use App\Http\Requests\PostStoreRequest;
use App\Http\Requests\PostUpdateRequest;

class PostController extends Controller
{
    public function index()
    {
        $query = Post::with('category');
        if (auth()->check() && auth()->user()->role === 'creator') {
            $query->where('user_id', auth()->id());
        }
        $posts = $query->latest()->paginate(10);
        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.posts.create', compact('categories'));
    }

    public function store(PostStoreRequest $request)
    {
        $data = $request->validated();
        if (auth()->check()) { $data['user_id'] = auth()->id(); }
        Post::create($data);
        return redirect()->route('admin.posts.index')->with('success','Post created.');
    }

    public function edit(Post $post)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.posts.edit', compact('post','categories'));
    }

    public function update(PostUpdateRequest $request, Post $post)
    {
        if (auth()->user()->role === 'creator' && $post->user_id !== auth()->id()) {
            abort(403, 'You can only update your own posts.');
        }
        $post->update($request->validated());
        return redirect()->route('posts.index')->with('success','Post updated.');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return back()->with('success','Post deleted.');
    }
}