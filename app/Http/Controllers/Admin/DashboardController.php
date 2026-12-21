<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\NewsletterSubscription;

class DashboardController extends Controller
{
    /**
     * Menghitung ringkasan data portal dan menampilkan beberapa artikel terbaru di dashboard admin.
     */
    public function index()
    {
        $stats = [
            'articles' => Article::count(),
            'published' => Article::where('status', 'published')->count(),
            'drafts' => Article::where('status', 'draft')->count(),
            'categories' => Category::count(),
            'total_views' => (int) Article::sum('views'),
        ];

        $recentArticles = Article::with(['category', 'author'])->latest()->take(6)->get();

        return view('admin.dashboard', compact('stats', 'recentArticles'));
    }
}
