@extends('layouts.public')

@section('title', $category->name . ' - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Category Header --}}
    <div class="mb-8">
        <nav class="mb-4">
            <ol class="flex items-center space-x-2 text-sm text-gray-600">
                <li><a href="{{ route('home') }}" class="hover:text-gray-900">Home</a></li>
                <li>/</li>
                <li class="text-gray-900">{{ $category->name }}</li>
            </ol>
        </nav>

        <div class="bg-white rounded-lg shadow-md p-8">
            @if($category->image_url)
            <div class="mb-6">
                <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-full h-64 object-cover rounded-lg">
            </div>
            @endif

            <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $category->name }}</h1>
            
            @if($category->description)
            <p class="text-lg text-gray-600 mb-4">{{ $category->description }}</p>
            @endif

            <p class="text-sm text-gray-500">{{ $category->published_articles_count }} articles</p>
        </div>
    </div>

    {{-- Articles List --}}
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Articles</h2>
        
        @if($articles->count() > 0)
        <div class="space-y-6">
            @foreach($articles as $article)
            <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow h-[280px]">
                <div class="md:flex h-full">
                    @if($article->featured_image_url)
                    <div class="md:w-2/5 flex-shrink-0 h-full">
                        <a href="{{ route('articles.show', $article->slug) }}" class="block h-full">
                            <img src="{{ $article->featured_image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                        </a>
                    </div>
                    @endif
                    <div class="{{ $article->featured_image_url ? 'md:w-3/5' : 'w-full' }} p-6 flex flex-col justify-between h-full">
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2">
                                <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-blue-600 transition-colors">{{ $article->title }}</a>
                            </h3>
                            <p class="text-gray-600 mb-4 line-clamp-3">{{ $article->excerpt }}</p>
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
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <p class="text-gray-600">No articles found in this category.</p>
        </div>
        @endif
    </div>
</div>
@endsection
