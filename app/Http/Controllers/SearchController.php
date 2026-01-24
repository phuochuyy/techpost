<?php

namespace App\Http\Controllers;

use App\Services\ArticleService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __construct(
        private ArticleService $articleService
    ) {
    }

    /**
     * Display search results.
     */
    public function index(Request $request): View
    {
        $query = $request->get('q', '');

        if (empty(trim($query))) {
            return view('public.search', [
                'query' => '',
                'articles' => collect([]),
            ]);
        }

        $articles = $this->articleService->searchArticles($query, 15);

        return view('public.search', [
            'query' => $query,
            'articles' => $articles,
        ]);
    }
}
