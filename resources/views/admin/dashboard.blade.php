@extends('layouts.master')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Admin Dashboard</h1>
    <p class="text-gray-600">Overview and quick actions.</p>
</div>

{{-- Stats --}}
<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
    <div class="bg-white shadow rounded-lg p-5">
        <div class="text-sm text-gray-500">Total Posts</div>
        <div class="text-3xl font-semibold">{{ $stats['posts'] }}</div>
        <div class="text-xs text-gray-400">Published: {{ $stats['posts_published'] }}</div>
    </div>
    <div class="bg-white shadow rounded-lg p-5">
        <div class="text-sm text-gray-500">Categories</div>
        <div class="text-3xl font-semibold">{{ $stats['categories'] }}</div>
    </div>
    <div class="bg-white shadow rounded-lg p-5">
        <div class="text-sm text-gray-500">Users</div>
        <div class="text-3xl font-semibold">{{ $stats['users'] }}</div>
    </div>
    <div class="bg-white shadow rounded-lg p-5">
        <div class="text-sm text-gray-500">Comments</div>
        <div class="text-3xl font-semibold">{{ $stats['comments'] }}</div>
    </div>
</div>

{{-- Quick actions --}}
<div class="bg-white shadow rounded-lg p-5 mb-8">
    <h2 class="text-lg font-semibold mb-4">Quick Actions</h2>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.posts.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">New Post</a>
        <a href="{{ route('admin.categories.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded">New Category</a>
        <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-gray-800 text-white rounded">Manage Users</a>
        <a href="{{ route('admin.posts.index') }}" class="px-4 py-2 bg-emerald-600 text-white rounded">All Posts</a>
    </div>
</div>

{{-- Latest posts --}}
<div class="bg-white shadow rounded-lg p-5">
    <h2 class="text-lg font-semibold mb-4">Latest Posts</h2>
    <div class="divide-y">
        @forelse($latestPosts as $post)
            <div class="py-3 flex items-center justify-between">
                <div>
                    <div class="font-medium">{{ $post->title }}</div>
                    <div class="text-xs text-gray-500">{{ $post->status }} • {{ optional($post->published_at)->diffForHumans() ?? '—' }}</div>
                </div>
                <div class="flex gap-2">
                    @if($post->status === 'draft')
                        <form method="POST" action="{{ route('admin.posts.publish', $post) }}">@csrf
                            <button class="px-3 py-1 bg-emerald-600 text-white rounded">Publish</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.posts.unpublish', $post) }}">@csrf
                            <button class="px-3 py-1 bg-yellow-600 text-white rounded">Unpublish</button>
                        </form>
                    @endif
                    <a href="{{ route('admin.posts.edit', $post) }}" class="px-3 py-1 bg-blue-600 text-white rounded">Edit</a>
                </div>
            </div>
        @empty
            <p class="text-gray-500">No posts yet.</p>
        @endforelse
    </div>
</div>
@endsection
