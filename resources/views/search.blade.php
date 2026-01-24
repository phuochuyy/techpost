@extends('layouts.public')

@section('title', $query ? "Search: {$query} - " . config('app.name') : 'Search - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Search Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">
            @if($query)
                Search Results for "{{ $query }}"
            @else
                Search Articles
            @endif
        </h1>
        
        {{-- Search Form --}}
        <form action="{{ route('search') }}" method="GET" class="max-w-2xl">
            <div class="flex gap-2">
                <input 
                    type="text" 
                    name="q" 
                    value="{{ $query }}"
                    placeholder="Search articles..." 
                    class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    autofocus
                >
                <button 
                    type="submit" 
                    class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 font-medium"
                >
                    Search
                </button>
            </div>
        </form>
    </div>

    {{-- Search Results --}}
    @if($query)
        @if($articles->count() > 0)
            <div class="space-y-6">
                @foreach($articles as $article)
                    <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow h-[280px]">
                        <div class="md:flex h-full">
                            @if($article->featured_image_url)
                            <div class="md:w-2/5 flex-shrink-0 h-full">
                                <a href="{{ route('articles.show', $article->slug) }}" class="block h-full">
                                    <img 
                                        src="{{ $article->featured_image_url }}" 
                                        alt="{{ $article->title }}" 
                                        class="w-full h-full object-cover"
                                    >
                                </a>
                            </div>
                            @endif
                            <div class="{{ $article->featured_image_url ? 'md:w-3/5' : 'w-full' }} p-6 flex flex-col justify-between h-full">
                                <div class="flex-1">
                                    <div class="mb-2">
                                        <a 
                                            href="{{ route('categories.show', $article->category->slug) }}" 
                                            class="text-blue-600 text-sm font-semibold hover:text-blue-800"
                                        >
                                            {{ $article->category->name }}
                                        </a>
                                    </div>
                                    <h2 class="text-2xl font-bold text-gray-900 mb-3 line-clamp-2">
                                        <a 
                                            href="{{ route('articles.show', $article->slug) }}" 
                                            class="hover:text-blue-600 transition-colors"
                                        >
                                            {{ $article->title }}
                                        </a>
                                    </h2>
                                    @if($article->excerpt)
                                    <p class="text-gray-600 mb-4 line-clamp-3">{{ $article->excerpt }}</p>
                                    @endif
                                    @if($article->tags->isNotEmpty())
                                    <div class="mb-4 flex flex-wrap gap-2">
                                        @foreach($article->tags as $tag)
                                        <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">
                                            {{ $tag->name }}
                                        </span>
                                        @endforeach
                                    </div>
                                    @endif
                                </div>
                                <div class="flex items-center justify-between text-sm text-gray-500 pt-4 border-t border-gray-100">
                                    <div class="flex items-center space-x-4">
                                        <span>By {{ $article->author->name }}</span>
                                        <span>{{ $article->published_at->format('M d, Y') }}</span>
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <span>{{ number_format($article->views_count) }} views</span>
                                        <span>{{ number_format($article->likes_count) }} likes</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $articles->links() }}
            </div>
        @else
            <div class="bg-white rounded-lg shadow-md p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">No articles found</h3>
                <p class="text-gray-600 mb-6">
                    We couldn't find any articles matching "{{ $query }}". Try different keywords.
                </p>
                <a 
                    href="{{ route('home') }}" 
                    class="inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-medium"
                >
                    Back to Home
                </a>
            </div>
        @endif
    @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Start searching</h3>
            <p class="text-gray-600">
                Enter keywords in the search box above to find articles.
            </p>
        </div>
    @endif
</div>
@endsection
