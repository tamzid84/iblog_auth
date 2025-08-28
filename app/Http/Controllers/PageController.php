<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Post;
use App\Models\Category;

class PageController extends Controller
{
    // Static pages
    public function categories()   { return view('categories'); }
    public function profile()      { return view('profile'); }
    public function login()        { return view('login'); }
    public function registerPage() { return view('register'); }
    public function singleBlog()   { return view('single-blog'); }
    public function welcome()      { return view('welcome'); }

    /** Handle login */
    public function loginSubmit(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required','min:6'],
        ]);

        // Attempt auth
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();
            // Block disabled accounts
            if (!$user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Your account is disabled. Contact an administrator.',
                ])->onlyInput('email');
            }

            // Redirect by role
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Welcome back, Admin!');
            }
            if ($user->role === 'creator') {
                // Creators manage posts
                return redirect()->route('admin.posts.index')->with('success', 'Welcome back!');
            }
            // Regular user/reader
            return redirect()->route('home')->with('success', 'Logged in successfully.');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ])->onlyInput('email');
    }

    /** Handle logout */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been logged out.');
    }

    /** Handle registration */
    public function registerSubmit(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required','string','min:3','max:100'],
            'email'    => ['required','email','max:255','unique:users,email'],
            'password' => ['required','string','min:6','max:100'],
        ]);

        $user = User::create([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'password'  => Hash::make($data['password']),
            'role'      => 'user',   // default role
            'is_active' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Registration successful!');
    }
}
