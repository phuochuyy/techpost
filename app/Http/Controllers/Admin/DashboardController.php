<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Comment;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard.
     */
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'articles' => Article::count(),
                'published' => Article::where('status', 'published')->count(),
                'comments' => Comment::count(),
                'pending' => Comment::pending()->count(),
            ],
            'recentArticles' => Article::latest()->limit(5)->get(),
            'pendingComments' => Comment::with('user')->pending()->latest()->limit(5)->get(),
        ]);
    }
}
