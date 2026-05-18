<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Author;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'articles'   => Article::count(),
            'published'  => Article::where('status', 'published')->count(),
            'drafts'     => Article::where('status', 'draft')->count(),
            'categories' => Category::count(),
            'authors'    => Author::count(),
            'views'      => Article::sum('views'),
        ];

        $recentArticles = Article::with(['category', 'author'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentArticles'));
    }
}
