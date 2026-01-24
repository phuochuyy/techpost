<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;

class ArticlePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view articles');
    }

    /**
     * Determine whether the user can view the model.
     * Public articles can be viewed by anyone, draft articles only by author, editor, or admin.
     */
    public function view(?User $user, Article $article): bool
    {
        // Published articles can be viewed by anyone (including guests)
        if ($article->status === 'published' && $article->published_at && $article->published_at <= now()) {
            return true;
        }

        // For draft/archived articles, require authentication
        if (!$user) {
            return false;
        }

        // Admin and editor can view all articles
        if ($user->can('view articles')) {
            return true;
        }

        // Author can view their own articles
        return $article->author_id === $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create articles');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Article $article): bool
    {
        // Admin and editor can edit any article
        if ($user->can('edit articles')) {
            return true;
        }

        // Author can only edit their own articles
        return $article->author_id === $user->id && $user->can('create articles');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Article $article): bool
    {
        // Admin and editor can delete any article
        if ($user->can('delete articles')) {
            return true;
        }

        // Author can only delete their own draft articles
        return $article->author_id === $user->id 
            && $article->status === 'draft' 
            && $user->can('create articles');
    }

    /**
     * Determine whether the user can publish the model.
     */
    public function publish(User $user, Article $article): bool
    {
        return $user->can('publish articles');
    }

    /**
     * Determine whether the user can unpublish the model.
     */
    public function unpublish(User $user, Article $article): bool
    {
        return $user->can('unpublish articles');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Article $article): bool
    {
        return $user->can('delete articles');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Article $article): bool
    {
        return $user->can('delete articles');
    }
}
