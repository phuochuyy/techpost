<?php

namespace App\Http\Controllers;

use App\Services\ArticleService;
use App\Services\CategoryService;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(
        private CategoryService $categoryService,
        private ArticleService $articleService
    ) {
    }

    /**
     * Display the specified category.
     */
    public function show(string $slug): View
    {
        $category = $this->categoryService->getCategoryBySlug($slug);

        if (!$category) {
            abort(404);
        }

        $articles = $this->articleService->getArticlesByCategory($category);

        return view('public.categories.show', [
            'category' => $category,
            'articles' => $articles,
        ]);
    }
}
