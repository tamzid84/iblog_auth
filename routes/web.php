<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PageController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PostShowController;

// Admin controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PostPublishController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Public pages
|--------------------------------------------------------------------------
*/
Route::get('/', [BlogController::class, 'home'])->name('home');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/post/{post:slug}', PostShowController::class)->name('post.show');

Route::get('/categories', [PageController::class, 'categories'])->name('categories.page');

// Profile routes (both names for compatibility)
// Route::get('/profile', [PageController::class, 'profile'])
//     ->name('profile.page')
//     ->middleware('auth');


   
 Route::middleware('auth')->group(function () {

    Route::get('/profile/edit', [ProfileController::class, 'edit'])
    ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])
        ->name('password.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::get('/single-blog', [PageController::class, 'singleBlog'])->name('single-blog.page');
Route::get('/welcome', [PageController::class, 'welcome'])->name('welcome.page');

/*
|--------------------------------------------------------------------------
| Auth pages
|--------------------------------------------------------------------------
*/
Route::get('/login', [PageController::class, 'login'])->name('login');
Route::post('/login', [PageController::class, 'loginSubmit'])->name('login.submit');

Route::get('/register', [PageController::class, 'registerPage'])->name('register');
Route::post('/register', [PageController::class, 'registerSubmit'])->name('register.submit');

Route::post('/logout', [PageController::class, 'logout'])->name('logout');




Route::middleware('auth')->group(function () {
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});

/*
|--------------------------------------------------------------------------
| Generic dashboard alias (used by many templates)
|--------------------------------------------------------------------------
| Redirects based on role:
| - admin   -> admin dashboard
| - creator -> posts index
| - others  -> home
*/
Route::get('/dashboard', function () {
    $user = auth()->user();
    if (!$user) {
        return redirect()->route('login');
    }

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role === 'creator') {
        return redirect()->route('admin.posts.index');
    }

    return redirect()->route('home');
})->name('dashboard')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Admin area
|--------------------------------------------------------------------------
| - Dashboard: admin only
| - Publish/Unpublish: admin only
| - Posts/Categories: creator or admin
| - Users: admin only
*/
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    // Admin-only dashboard
    Route::get('/dashboard', DashboardController::class)
        ->middleware('role:admin')
        ->name('dashboard');

    // Admin-only actions
    Route::middleware('role:admin')->group(function () {
        // Publish / Unpublish posts
        Route::post('/posts/{post}/publish',   [PostPublishController::class, 'publish'])->name('posts.publish');
        Route::post('/posts/{post}/unpublish', [PostPublishController::class, 'unpublish'])->name('posts.unpublish');

        // User management
        Route::get('/users',                  [UserController::class, 'index'])->name('users.index');
        Route::put('/users/{user}',           [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}',        [UserController::class, 'destroy'])->name('users.destroy');
    });

    // Creator + Admin content management
    Route::middleware('role:creator,admin')->group(function () {
        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('posts', PostController::class)->except('show');
    });
});
