<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

class CategoryService
{
    /**
     * Get main categories (parent categories only).
     */
    public function getMainCategories(int $limit = 8): Collection
    {
        return Category::where('is_active', true)
            ->whereNull('parent_id')
            ->withCount(['publishedArticles'])
            ->orderBy('order')
            ->limit($limit)
            ->get();
    }

    /**
     * Get popular categories (by article count).
     */
    public function getPopularCategories(int $limit = 6): Collection
    {
        return Category::where('is_active', true)
            ->whereNull('parent_id')
            ->whereHas('publishedArticles')
            ->withCount(['publishedArticles'])
            ->orderBy('published_articles_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get category by slug.
     */
    public function getCategoryBySlug(string $slug): ?Category
    {
        return Category::where('slug', $slug)
            ->where('is_active', true)
            ->with(['parent', 'children'])
            ->withCount(['publishedArticles'])
            ->first();
    }

    /**
     * Get active main categories with their active subcategories.
     */
    public function getCategoryTree(): Collection
    {
        return Category::where('is_active', true)
            ->whereNull('parent_id')
            ->with(['children' => fn ($query) => $query->where('is_active', true)->withCount('publishedArticles')])
            ->withCount('publishedArticles')
            ->orderBy('order')
            ->orderBy('name')
            ->get();
    }

    /**
     * Get all active categories.
     */
    public function getAllActiveCategories(bool $parentOnly = false): Collection
    {
        $query = Category::where('is_active', true);

        if ($parentOnly) {
            $query->whereNull('parent_id');
        }

        return $query->withCount(['publishedArticles'])
            ->orderBy('order')
            ->get();
    }
}
