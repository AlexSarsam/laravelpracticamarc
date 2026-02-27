<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'posts'    => Post::count(),
            'users'    => User::count(),
            'comments' => Comment::count(),
            'published' => Post::where('status', 'published')->count(),
            'drafts'    => Post::where('status', 'draft')->count(),
        ];

        $recentPosts = Post::with('author')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentPosts'));
    }
}
