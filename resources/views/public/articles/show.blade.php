@extends('layouts.app')

@section('title', $article->title . ' - ' . config('app.name'))

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Breadcrumb --}}
    <nav class="mb-6">
        <ol class="flex items-center space-x-2 text-sm text-gray-600">
            <li><a href="{{ route('home') }}" class="hover:text-gray-900">Home</a></li>
            <li>/</li>
            <li><a href="{{ route('categories.show', $article->category->slug) }}" class="hover:text-gray-900">{{ $article->category->name }}</a></li>
            <li>/</li>
            <li class="text-gray-900">{{ $article->title }}</li>
        </ol>
    </nav>

    <article class="bg-white rounded-lg shadow-md overflow-hidden">
        {{-- Featured Image --}}
        @if($article->featured_image_url)
        <div class="w-full h-[400px] md:h-[500px] overflow-hidden">
            <img src="{{ $article->featured_image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
        </div>
        @endif

        <div class="p-8">
            {{-- Category & Meta --}}
            <div class="mb-4">
                <a href="{{ route('categories.show', $article->category->slug) }}" class="inline-block bg-blue-100 text-blue-800 text-sm font-semibold px-3 py-1 rounded-full hover:bg-blue-200">
                    {{ $article->category->name }}
                </a>
            </div>

            {{-- Title --}}
            <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $article->title }}</h1>

            {{-- Meta Information --}}
            <div class="flex items-center space-x-4 text-sm text-gray-600 mb-6 pb-6 border-b border-gray-200">
                <div class="flex items-center">
                    <span class="font-medium">By {{ $article->author->name }}</span>
                </div>
                <span>{{ $article->published_at->format('F d, Y') }}</span>
                <div class="flex items-center space-x-4">
                    <span>{{ number_format($article->views_count) }} views</span>
                    <span>{{ number_format($article->likes_count) }} likes</span>
                </div>
            </div>

            {{-- Excerpt --}}
            @if($article->excerpt)
            <p class="text-xl text-gray-700 mb-6">{{ $article->excerpt }}</p>
            @endif

            {{-- Content --}}
            <div class="prose prose-lg max-w-none mb-8">
                {{-- content_html is sanitized, see ArticleContentRenderer --}}
                {!! $article->content_html !!}
            </div>

            {{-- Tags --}}
            @if($article->tags->isNotEmpty())
            <div class="mb-8 pt-6 border-t border-gray-200">
                <h3 class="text-sm font-semibold text-gray-900 mb-3">Tags:</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($article->tags as $tag)
                    <span class="bg-gray-100 text-gray-700 text-sm px-3 py-1 rounded-full">{{ $tag->name }}</span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </article>

    {{-- Comments Section --}}
    <div class="mt-8 bg-white rounded-lg shadow-md p-8" id="comments-section">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">
            Comments 
            <span class="text-lg font-normal text-gray-500">({{ $article->approvedComments->count() }})</span>
        </h2>

        {{-- Success Message --}}
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
        @endif

        {{-- Comment Form (for authenticated users) --}}
        @auth
        <div class="mb-8 pb-8 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Add a comment</h3>
            <form action="{{ route('comments.store', $article) }}" method="POST" id="comment-form">
                @csrf
                <div class="mb-4">
                    <textarea 
                        name="content" 
                        id="comment-content"
                        rows="4" 
                        required
                        placeholder="Write your comment here..."
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('content') border-red-500 @enderror"
                    >{{ old('content') }}</textarea>
                    @error('content')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <button 
                    type="submit" 
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 font-medium"
                >
                    Post Comment
                </button>
            </form>
        </div>
        @else
        <div class="mb-8 pb-8 border-b border-gray-200 text-center">
            <p class="text-gray-600 mb-4">Please <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-medium">login</a> to leave a comment.</p>
        </div>
        @endauth

        {{-- Comments List --}}
        @if($article->approvedComments->isNotEmpty())
            <div class="space-y-6">
                @foreach($article->approvedComments as $comment)
                    @include('components.comment-item', ['comment' => $comment, 'article' => $article, 'level' => 0])
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <p class="text-gray-600">No comments yet. Be the first to comment!</p>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function toggleReplyForm(commentId) {
    const form = document.getElementById('reply-form-' + commentId);
    if (form) {
        form.classList.toggle('hidden');
        if (!form.classList.contains('hidden')) {
            form.querySelector('textarea').focus();
        }
    }
}

function toggleEditForm(commentId) {
    const viewDiv = document.getElementById('comment-view-' + commentId);
    const editDiv = document.getElementById('comment-edit-' + commentId);
    
    if (viewDiv && editDiv) {
        viewDiv.classList.toggle('hidden');
        editDiv.classList.toggle('hidden');
        
        if (!editDiv.classList.contains('hidden')) {
            editDiv.querySelector('textarea').focus();
        }
    }
}

// Scroll to comment if hash is present
document.addEventListener('DOMContentLoaded', function() {
    if (window.location.hash) {
        const target = document.querySelector(window.location.hash);
        if (target) {
            setTimeout(() => {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 100);
        }
    }
});
</script>
@endpush
@endsection
