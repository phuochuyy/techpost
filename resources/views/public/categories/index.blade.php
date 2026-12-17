@extends('layouts.app')

@section('title', 'Categories - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <nav class="mb-4" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-2 text-sm text-gray-600">
            <li><a href="{{ route('home') }}" class="hover:text-gray-900">Home</a></li>
            <li aria-hidden="true">/</li>
            <li class="text-gray-900" aria-current="page">Categories</li>
        </ol>
    </nav>

    <h1 class="text-4xl font-bold text-gray-900 mb-8">Categories</h1>

    @if($categories->isEmpty())
    <p class="text-gray-600">No categories yet.</p>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($categories as $category)
        <section class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-start justify-between gap-4">
                <h2 class="text-xl font-bold text-gray-900">
                    <a href="{{ route('categories.show', $category->slug) }}" class="hover:text-blue-600">{{ $category->name }}</a>
                </h2>
                <span class="shrink-0 text-sm text-gray-600 bg-gray-100 px-2 py-1 rounded-full">
                    {{ trans_choice(':count article|:count articles', $category->published_articles_count) }}
                </span>
            </div>

            @if($category->description)
            <p class="text-gray-600 mt-2">{{ $category->description }}</p>
            @endif

            @if($category->children->isNotEmpty())
            <ul class="mt-4 pt-4 border-t border-gray-200 space-y-1">
                @foreach($category->children as $child)
                <li>
                    <a href="{{ route('categories.show', $child->slug) }}" class="flex items-center justify-between px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-50 hover:text-blue-600">
                        <span>{{ $child->name }}</span>
                        <span class="text-sm text-gray-600">{{ $child->published_articles_count }}</span>
                    </a>
                </li>
                @endforeach
            </ul>
            @endif
        </section>
        @endforeach
    </div>
    @endif
</div>
@endsection
