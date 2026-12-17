<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ArticleService
{
    /**
     * Get featured article (most viewed in last 30 days, or overall most viewed).
     */
    public function getFeaturedArticle(): ?Article
    {
        $featuredArticle = Article::published()
            ->where('published_at', '>=', now()->subDays(30))
            ->orderBy('views_count', 'desc')
            ->with(['category', 'author', 'tags'])
            ->first();

        // If no featured article in last 30 days, get most viewed overall
        if (! $featuredArticle) {
            $featuredArticle = Article::published()
                ->orderBy('views_count', 'desc')
                ->with(['category', 'author', 'tags'])
                ->first();
        }

        return $featuredArticle;
    }

    /**
     * Get latest published articles.
     */
    public function getLatestArticles(int $limit = 6): Collection
    {
        return Article::published()
            ->with(['category', 'author', 'tags'])
            ->orderBy('published_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get popular articles (most viewed, excluding featured).
     */
    public function getPopularArticles(?Article $excludeArticle = null, int $limit = 5): Collection
    {
        return Article::published()
            ->when($excludeArticle, fn ($query) => $query->where('id', '!=', $excludeArticle->id))
            ->orderBy('views_count', 'desc')
            ->with(['category', 'author'])
            ->limit($limit)
            ->get();
    }

    /**
     * Get articles by category.
     */
    public function getArticlesByCategory(Category $category, int $perPage = 15): LengthAwarePaginator
    {
        return $category->publishedArticles()
            ->with(['category', 'author', 'tags'])
            ->orderBy('published_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get article by slug.
     */
    public function getArticleBySlug(string $slug): ?Article
    {
        return Article::published()
            ->where('slug', $slug)
            ->with([
                'category',
                'author',
                'tags',
                'approvedComments.user',
                'approvedComments.approvedReplies.user',
            ])
            ->first();
    }

    /**
     * Increment article views.
     */
    public function incrementViews(Article $article): void
    {
        $article->incrementViews();
    }

    /**
     * Search articles.
     */
    public function searchArticles(string $query, int $perPage = 15): LengthAwarePaginator
    {
        return Article::published()
            ->where(function ($q) use ($query) {
                $q->where('title', 'ilike', "%{$query}%")
                    ->orWhere('excerpt', 'ilike', "%{$query}%")
                    ->orWhere('content', 'ilike', "%{$query}%");
            })
            ->with(['category', 'author', 'tags'])
            ->orderBy('published_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }
}
