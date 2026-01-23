<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    /**
     * Display the homepage.
     */
    public function index(): Response
    {
        // Featured article (most viewed in last 30 days)
        $featuredArticle = Article::published()
            ->where('published_at', '>=', now()->subDays(30))
            ->orderBy('views_count', 'desc')
            ->with(['category', 'author', 'tags'])
            ->first();

        // If no featured article in last 30 days, get most viewed overall
        if (!$featuredArticle) {
            $featuredArticle = Article::published()
                ->orderBy('views_count', 'desc')
                ->with(['category', 'author', 'tags'])
                ->first();
        }

        // Latest articles (6 most recent)
        $latestArticles = Article::published()
            ->with(['category', 'author', 'tags'])
            ->orderBy('published_at', 'desc')
            ->limit(6)
            ->get();

        // Popular articles (most viewed, excluding featured)
        $popularArticles = Article::published()
            ->when($featuredArticle, fn($query) => $query->where('id', '!=', $featuredArticle->id))
            ->orderBy('views_count', 'desc')
            ->with(['category', 'author'])
            ->limit(5)
            ->get();

        // Categories with article counts
        $categories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->withCount(['publishedArticles'])
            ->orderBy('order')
            ->limit(8)
            ->get();

        // Popular categories (by article count)
        $popularCategories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->whereHas('publishedArticles')
            ->withCount(['publishedArticles'])
            ->orderBy('published_articles_count', 'desc')
            ->limit(6)
            ->get();

        return Inertia::render('home', [
            'featuredArticle' => $featuredArticle,
            'latestArticles' => $latestArticles,
            'popularArticles' => $popularArticles,
            'categories' => $categories,
            'popularCategories' => $popularCategories,
        ]);
    }
}
