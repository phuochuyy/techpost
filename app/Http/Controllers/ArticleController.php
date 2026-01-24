<?php

namespace App\Http\Controllers;

use App\Services\ArticleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function __construct(
        private ArticleService $articleService
    ) {
    }

    /**
     * Display the specified article.
     */
    public function show(string $slug): View|RedirectResponse
    {
        $article = $this->articleService->getArticleBySlug($slug);

        if (!$article) {
            abort(404);
        }

        $this->articleService->incrementViews($article);

        return view('public.articles.show', [
            'article' => $article,
        ]);
    }
}
