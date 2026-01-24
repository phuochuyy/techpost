<?php

namespace App\Http\Controllers;

use App\Services\ArticleService;
use App\Services\CategoryService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private ArticleService $articleService,
        private CategoryService $categoryService
    ) {
    }

    /**
     * Display the homepage.
     */
    public function index(): View
    {
        $featuredArticle = $this->articleService->getFeaturedArticle();
        $latestArticles = $this->articleService->getLatestArticles(6);
        $popularArticles = $this->articleService->getPopularArticles($featuredArticle, 5);
        $categories = $this->categoryService->getMainCategories(8);
        $popularCategories = $this->categoryService->getPopularCategories(6);

        return view('public.home', [
            'featuredArticle' => $featuredArticle,
            'latestArticles' => $latestArticles,
            'popularArticles' => $popularArticles,
            'categories' => $categories,
            'popularCategories' => $popularCategories,
        ]);
    }
}
