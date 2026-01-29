@extends('layouts.admin')

@section('title', $article->title . ' - Admin')

@section('page-title', 'Article Details')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div class="flex items-center space-x-4">
        <a href="{{ route('admin.articles.index') }}" class="text-gray-600 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">{{ $article->title }}</h1>
    </div>
    <div class="flex items-center space-x-2">
        <a href="{{ route('articles.show', $article->slug) }}" target="_blank" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 font-medium flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
            </svg>
            <span>View Public</span>
        </a>
        <a href="{{ route('admin.articles.edit', $article) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-medium flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
            <span>Edit</span>
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Main Content --}}
    <div class="lg:col-span-2 space-y-6">
        {{-- Featured Image --}}
        @if($article->featured_image_url)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <img src="{{ $article->featured_image_url }}" alt="{{ $article->title }}" class="w-full h-96 object-cover">
        </div>
        @endif

        {{-- Article Content --}}
        <div class="bg-white rounded-lg shadow p-8">
            <div class="mb-6">
                <div class="flex items-center space-x-4 mb-4">
                    <span class="px-3 py-1 text-sm font-semibold rounded-full 
                        {{ $article->status === 'published' ? 'bg-green-100 text-green-800' : 
                           ($article->status === 'draft' ? 'bg-gray-100 text-gray-800' : 'bg-red-100 text-red-800') }}">
                        {{ ucfirst($article->status) }}
                    </span>
                    <span class="text-sm text-gray-500">{{ $article->category->name }}</span>
                    <span class="text-sm text-gray-500">By {{ $article->author->name }}</span>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $article->title }}</h1>
                @if($article->excerpt)
                <p class="text-lg text-gray-600 mb-4">{{ $article->excerpt }}</p>
                @endif
                <div class="flex items-center space-x-4 text-sm text-gray-500">
                    <span>Created: {{ $article->created_at->format('M d, Y') }}</span>
                    @if($article->published_at)
                    <span>Published: {{ $article->published_at->format('M d, Y') }}</span>
                    @endif
                    <span>Views: {{ number_format($article->views_count) }}</span>
                </div>
            </div>

            <div class="prose max-w-none">
                {!! nl2br(e($article->content)) !!}
            </div>

            @if($article->tags->isNotEmpty())
            <div class="mt-8 pt-6 border-t border-gray-200">
                <h3 class="text-sm font-medium text-gray-700 mb-3">Tags</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($article->tags as $tag)
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full">{{ $tag->name }}</span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- Comments --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Comments ({{ $article->comments->count() }})</h2>
            @if($article->comments->isEmpty())
                <p class="text-gray-500">No comments yet.</p>
            @else
                <div class="space-y-4">
                    @foreach($article->comments->take(5) as $comment)
                    <div class="border-b border-gray-200 pb-4 last:border-0 last:pb-0">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center space-x-2">
                                <span class="font-semibold text-gray-900">{{ $comment->user->name }}</span>
                                <span class="text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $comment->is_approved ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ $comment->is_approved ? 'Approved' : 'Pending' }}
                            </span>
                        </div>
                        <p class="text-gray-700">{{ \Illuminate\Support\Str::limit($comment->content, 200) }}</p>
                    </div>
                    @endforeach
                </div>
                @if($article->comments->count() > 5)
                <div class="mt-4">
                    <a href="{{ route('admin.comments.index', ['article_id' => $article->id]) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                        View all comments →
                    </a>
                </div>
                @endif
            @endif
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="space-y-6">
        {{-- Article Info --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Article Information</h3>
            <dl class="space-y-3">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                    <dd class="mt-1">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                            {{ $article->status === 'published' ? 'bg-green-100 text-green-800' : 
                               ($article->status === 'draft' ? 'bg-gray-100 text-gray-800' : 'bg-red-100 text-red-800') }}">
                            {{ ucfirst($article->status) }}
                        </span>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Category</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $article->category->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Author</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $article->author->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Views</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ number_format($article->views_count) }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Created</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $article->created_at->format('M d, Y H:i') }}</dd>
                </div>
                @if($article->published_at)
                <div>
                    <dt class="text-sm font-medium text-gray-500">Published</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $article->published_at->format('M d, Y H:i') }}</dd>
                </div>
                @endif
                <div>
                    <dt class="text-sm font-medium text-gray-500">Slug</dt>
                    <dd class="mt-1 text-sm text-gray-900 font-mono">{{ $article->slug }}</dd>
                </div>
            </dl>
        </div>

        {{-- Actions --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions</h3>
            <div class="space-y-2">
                @if($article->status === 'published')
                <form action="{{ route('admin.articles.unpublish', $article) }}" method="POST" onsubmit="return confirm('Are you sure you want to unpublish this article?');">
                    @csrf
                    <button type="submit" class="w-full bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 font-medium">
                        Unpublish
                    </button>
                </form>
                @else
                <form action="{{ route('admin.articles.publish', $article) }}" method="POST" onsubmit="return confirm('Are you sure you want to publish this article?');">
                    @csrf
                    <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 font-medium">
                        Publish
                    </button>
                </form>
                @endif
                <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this article? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 font-medium">
                        Delete
                    </button>
                </form>
            </div>
        </div>

        {{-- SEO Info --}}
        @if($article->meta_title || $article->meta_description)
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">SEO</h3>
            <dl class="space-y-3">
                @if($article->meta_title)
                <div>
                    <dt class="text-sm font-medium text-gray-500">Meta Title</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $article->meta_title }}</dd>
                </div>
                @endif
                @if($article->meta_description)
                <div>
                    <dt class="text-sm font-medium text-gray-500">Meta Description</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $article->meta_description }}</dd>
                </div>
                @endif
            </dl>
        </div>
        @endif
    </div>
</div>
@endsection
