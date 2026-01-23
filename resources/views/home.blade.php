@extends('layouts.public')

@section('title', 'Home - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Featured Article --}}
    @if($featuredArticle)
    <div class="mb-12">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="md:flex">
                @if($featuredArticle->featured_image_url)
                <div class="md:w-1/2">
                    <img src="{{ $featuredArticle->featured_image_url }}" alt="{{ $featuredArticle->title }}" class="w-full h-64 md:h-full object-cover">
                </div>
                @endif
                <div class="md:w-1/2 p-8">
                    <div class="mb-4">
                        <a href="#" class="inline-block bg-blue-100 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full">
                            {{ $featuredArticle->category->name }}
                        </a>
                    </div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-4">
                        <a href="#" class="hover:text-blue-600">{{ $featuredArticle->title }}</a>
                    </h1>
                    <p class="text-gray-600 mb-6">{{ $featuredArticle->excerpt }}</p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4 text-sm text-gray-500">
                            <span>By {{ $featuredArticle->author->name }}</span>
                            <span>{{ $featuredArticle->published_at->format('M d, Y') }}</span>
                            <span>{{ number_format($featuredArticle->views_count) }} views</span>
                        </div>
                        <a href="#" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-medium">
                            Read More
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Main Content --}}
        <div class="lg:col-span-2">
            {{-- Latest Articles --}}
            <section class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Latest Articles</h2>
                <div class="space-y-6">
                    @forelse($latestArticles as $article)
                    <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                        <div class="md:flex">
                            @if($article->featured_image_url)
                            <div class="md:w-1/3">
                                <img src="{{ $article->featured_image_url }}" alt="{{ $article->title }}" class="w-full h-48 object-cover">
                            </div>
                            @endif
                            <div class="md:w-2/3 p-6">
                                <div class="mb-2">
                                    <a href="#" class="text-blue-600 text-sm font-semibold">{{ $article->category->name }}</a>
                                </div>
                                <h3 class="text-xl font-bold text-gray-900 mb-2">
                                    <a href="#" class="hover:text-blue-600">{{ $article->title }}</a>
                                </h3>
                                <p class="text-gray-600 mb-4 line-clamp-2">{{ $article->excerpt }}</p>
                                <div class="flex items-center justify-between text-sm text-gray-500">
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
                    @empty
                    <p class="text-gray-600">No articles found.</p>
                    @endforelse
                </div>
            </section>

            {{-- Popular Articles --}}
            <section>
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Popular Articles</h2>
                <div class="space-y-4">
                    @forelse($popularArticles as $article)
                    <article class="bg-white rounded-lg shadow p-4 hover:shadow-md transition-shadow">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">
                            <a href="#" class="hover:text-blue-600">{{ $article->title }}</a>
                        </h3>
                        <div class="flex items-center justify-between text-sm text-gray-500">
                            <div class="flex items-center space-x-3">
                                <span>{{ $article->category->name }}</span>
                                <span>{{ $article->published_at->format('M d, Y') }}</span>
                            </div>
                            <span>{{ number_format($article->views_count) }} views</span>
                        </div>
                    </article>
                    @empty
                    <p class="text-gray-600">No popular articles found.</p>
                    @endforelse
                </div>
            </section>
        </div>

        {{-- Sidebar --}}
        <aside class="lg:col-span-1">
            {{-- Categories --}}
            <section class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Categories</h2>
                <div class="space-y-3">
                    @forelse($categories as $category)
                    <a href="#" class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 transition-colors">
                        <span class="font-medium text-gray-900">{{ $category->name }}</span>
                        <span class="text-sm text-gray-500 bg-gray-100 px-2 py-1 rounded-full">
                            {{ $category->published_articles_count }}
                        </span>
                    </a>
                    @empty
                    <p class="text-gray-600 text-sm">No categories found.</p>
                    @endforelse
                </div>
            </section>

            {{-- Popular Categories --}}
            <section class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Popular Categories</h2>
                <div class="space-y-3">
                    @forelse($popularCategories as $category)
                    <a href="#" class="block p-3 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="flex items-center justify-between">
                            <span class="font-medium text-gray-900">{{ $category->name }}</span>
                            <span class="text-sm text-gray-500">{{ $category->published_articles_count }} articles</span>
                        </div>
                    </a>
                    @empty
                    <p class="text-gray-600 text-sm">No popular categories found.</p>
                    @endforelse
                </div>
            </section>
        </aside>
    </div>
</div>
@endsection
