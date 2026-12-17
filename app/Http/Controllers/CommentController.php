<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CommentController extends Controller
{
    /**
     * Display a listing of comments (admin panel).
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Comment::class);

        $query = Comment::with(['user', 'article'])->latest();

        // Filter by approval status
        if ($request->status === 'pending') {
            $query->pending();
        } elseif ($request->status === 'approved') {
            $query->approved();
        }

        // Filter by article
        $article = $request->filled('article_id')
            ? Article::findOrFail($request->integer('article_id'))
            : null;

        if ($article) {
            $query->whereBelongsTo($article);
        }

        // Search by content or author name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('content', 'ilike', "%{$search}%")
                    ->orWhereHas('user', fn ($user) => $user->where('name', 'ilike', "%{$search}%"));
            });
        }

        $comments = $query->paginate(20)->withQueryString();

        return view('admin.comments.index', compact('comments', 'article'));
    }

    /**
     * Store a newly created comment.
     */
    public function store(Request $request, Article $article): RedirectResponse
    {
        $this->authorize('create', Comment::class);

        $validated = $request->validate([
            'content' => ['required', 'string', 'min:3', 'max:5000'],
            'parent_id' => ['nullable', 'exists:comments,id'],
        ]);

        // Verify parent comment belongs to the same article if provided
        if (isset($validated['parent_id'])) {
            $parentComment = Comment::findOrFail($validated['parent_id']);
            if ($parentComment->article_id !== $article->id) {
                throw ValidationException::withMessages([
                    'parent_id' => ['The parent comment does not belong to this article.'],
                ]);
            }
        }

        // Auto-approve if user has permission, otherwise require moderation
        $isApproved = Gate::forUser(Auth::user())->allows('approve comments');

        $comment = Comment::create([
            'article_id' => $article->id,
            'user_id' => Auth::id(),
            'parent_id' => $validated['parent_id'] ?? null,
            'content' => $validated['content'],
            'is_approved' => $isApproved,
        ]);

        return redirect()
            ->route('articles.show', $article->slug)
            ->with('success', $isApproved ? 'Comment added successfully.' : 'Comment submitted and is pending approval.')
            ->withFragment('comment-'.$comment->id);
    }

    /**
     * Update the specified comment.
     */
    public function update(Request $request, Article $article, Comment $comment): RedirectResponse
    {
        // Verify comment belongs to article
        if ($comment->article_id !== $article->id) {
            abort(404);
        }

        $this->authorize('update', $comment);

        $validated = $request->validate([
            'content' => ['required', 'string', 'min:3', 'max:5000'],
        ]);

        $comment->update([
            'content' => $validated['content'],
        ]);

        return redirect()
            ->route('articles.show', $article->slug)
            ->with('success', 'Comment updated successfully.')
            ->withFragment('comment-'.$comment->id);
    }

    /**
     * Remove the specified comment.
     */
    public function destroy(Article $article, Comment $comment): RedirectResponse
    {
        // Verify comment belongs to article
        if ($comment->article_id !== $article->id) {
            abort(404);
        }

        $this->authorize('delete', $comment);

        $comment->delete();

        return redirect()
            ->route('articles.show', $article->slug)
            ->with('success', 'Comment deleted successfully.');
    }

    /**
     * Remove the specified comment from the admin panel.
     */
    public function adminDestroy(Comment $comment): RedirectResponse
    {
        $this->authorize('delete', $comment);

        $comment->delete();

        return redirect()
            ->back()
            ->with('success', 'Comment deleted successfully.');
    }

    /**
     * Approve the specified comment.
     */
    public function approve(Comment $comment): RedirectResponse
    {
        $this->authorize('approve', $comment);

        $comment->update(['is_approved' => true]);

        return redirect()
            ->back()
            ->with('success', 'Comment approved successfully.');
    }

    /**
     * Reject the specified comment.
     */
    public function reject(Comment $comment): RedirectResponse
    {
        $this->authorize('reject', $comment);

        $comment->update(['is_approved' => false]);

        return redirect()
            ->back()
            ->with('success', 'Comment rejected successfully.');
    }
}
