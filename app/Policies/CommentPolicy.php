<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    /**
     * Determine whether the user can view any models.
     * Comments are public (approved ones), but this method is for admin views.
     */
    public function viewAny(?User $user): bool
    {
        // Approved comments are public
        return true;
    }

    /**
     * Determine whether the user can view the model.
     * Approved comments are public.
     */
    public function view(?User $user, Comment $comment): bool
    {
        // Approved comments can be viewed by anyone
        if ($comment->is_approved) {
            return true;
        }

        // Unapproved comments can only be viewed by:
        // - The comment owner
        // - Admin/Editor with view comments permission
        if (! $user) {
            return false;
        }

        return $comment->user_id === $user->id || $user->can('view comments');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create comments');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Comment $comment): bool
    {
        // Admin and editor can edit any comment
        if ($user->can('edit comments')) {
            return true;
        }

        // User can only edit their own comments
        return $comment->user_id === $user->id && $user->can('create comments');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Comment $comment): bool
    {
        // Admin and editor can delete any comment
        if ($user->can('delete comments')) {
            return true;
        }

        // User can only delete their own comments
        return $comment->user_id === $user->id && $user->can('create comments');
    }

    /**
     * Determine whether the user can approve the model.
     */
    public function approve(User $user, Comment $comment): bool
    {
        return $user->can('approve comments');
    }

    /**
     * Determine whether the user can reject the model.
     */
    public function reject(User $user, Comment $comment): bool
    {
        return $user->can('reject comments');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Comment $comment): bool
    {
        return $user->can('delete comments');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Comment $comment): bool
    {
        return $user->can('delete comments');
    }
}
