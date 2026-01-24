@extends('layouts.public')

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
                {!! $article->content !!}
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
    @if($article->approvedComments->isNotEmpty())
    <div class="mt-8 bg-white rounded-lg shadow-md p-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Comments</h2>
        <div class="space-y-6">
            @foreach($article->approvedComments as $comment)
            <div class="border-b border-gray-200 pb-6 last:border-0 last:pb-0">
                <div class="flex items-start space-x-4">
                    <div class="flex-1">
                        <div class="flex items-center space-x-2 mb-2">
                            <span class="font-semibold text-gray-900">{{ $comment->user->name }}</span>
                            <span class="text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-gray-700">{{ $comment->content }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
