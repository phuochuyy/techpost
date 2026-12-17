@extends('layouts.admin')

@section('title', $category->name . ' - Admin')

@section('page-title', 'Category Details')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div class="flex items-center space-x-4">
        <a href="{{ route('admin.categories.index') }}" class="text-gray-600 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">{{ $category->name }}</h1>
    </div>
    <div class="flex items-center space-x-2">
        <a href="{{ route('categories.show', $category->slug) }}" target="_blank" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 font-medium flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
            </svg>
            <span>View Public</span>
        </a>
        <a href="{{ route('admin.categories.edit', $category) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-medium flex items-center space-x-2">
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
        {{-- Category Image --}}
        @if($category->image_url)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-full h-96 object-cover">
        </div>
        @endif

        {{-- Category Info --}}
        <div class="bg-white rounded-lg shadow p-8">
            <div class="mb-6">
                <div class="flex items-center space-x-4 mb-4">
                    <span class="px-3 py-1 text-sm font-semibold rounded-full 
                        {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $category->is_active ? 'Active' : 'Inactive' }}
                    </span>
                    @if($category->parent)
                        <span class="text-sm text-gray-500">Parent: {{ $category->parent->name }}</span>
                    @else
                        <span class="text-sm text-gray-500">Main Category</span>
                    @endif
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $category->name }}</h1>
                @if($category->description)
                <p class="text-lg text-gray-600 mb-4">{{ $category->description }}</p>
                @endif
                <div class="flex items-center space-x-4 text-sm text-gray-500">
                    <span>Slug: <code class="bg-gray-100 text-gray-700 px-2 py-1 rounded">{{ $category->slug }}</code></span>
                    <span>Order: {{ $category->order }}</span>
                    <span>Created: {{ $category->created_at->format('M d, Y') }}</span>
                </div>
            </div>
        </div>

        {{-- Child Categories --}}
        @if($category->children->isNotEmpty())
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Child Categories ({{ $category->children->count() }})</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($category->children as $child)
                <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50">
                    <div class="flex items-center justify-between">
                        <div>
                            <a href="{{ route('admin.categories.show', $child) }}" class="text-sm font-medium text-gray-900 hover:text-blue-600">
                                {{ $child->name }}
                            </a>
                            <p class="text-xs text-gray-500 mt-1">{{ $child->articles_count }} articles</p>
                        </div>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                            {{ $child->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $child->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Articles --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Articles ({{ $category->articles->count() }})</h2>
            @if($category->articles->isEmpty())
                <p class="text-gray-500">No articles in this category yet.</p>
            @else
                <div class="space-y-4">
                    @foreach($category->articles->take(10) as $article)
                    <div class="border-b border-gray-200 pb-4 last:border-0 last:pb-0">
                        <div class="flex items-center justify-between mb-2">
                            <div>
                                <a href="{{ route('admin.articles.show', $article) }}" class="font-semibold text-gray-900 hover:text-blue-600">
                                    {{ $article->title }}
                                </a>
                                <p class="text-sm text-gray-500 mt-1">By {{ $article->author->name }} • {{ $article->created_at->format('M d, Y') }}</p>
                            </div>
                            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $article->status === 'published' ? 'bg-green-100 text-green-800' : 
                                   ($article->status === 'draft' ? 'bg-gray-100 text-gray-800' : 'bg-red-100 text-red-800') }}">
                                {{ ucfirst($article->status) }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
                @if($category->articles->count() > 10)
                <div class="mt-4">
                    <a href="{{ route('admin.articles.index', ['category_id' => $category->id]) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                        View all articles →
                    </a>
                </div>
                @endif
            @endif
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="space-y-6">
        {{-- Category Info --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Category Information</h3>
            <dl class="space-y-3">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                    <dd class="mt-1">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                            {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $category->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </dd>
                </div>
                @if($category->parent)
                <div>
                    <dt class="text-sm font-medium text-gray-500">Parent Category</dt>
                    <dd class="mt-1">
                        <a href="{{ route('admin.categories.show', $category->parent) }}" class="text-sm text-blue-600 hover:text-blue-800">
                            {{ $category->parent->name }}
                        </a>
                    </dd>
                </div>
                @endif
                <div>
                    <dt class="text-sm font-medium text-gray-500">Total Articles</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $category->articles->count() }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Published Articles</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $category->publishedArticles()->count() }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Child Categories</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $category->children->count() }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Order</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $category->order }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Slug</dt>
                    <dd class="mt-1 text-sm text-gray-900 font-mono">{{ $category->slug }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Created</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $category->created_at->format('M d, Y H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Updated</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $category->updated_at->format('M d, Y H:i') }}</dd>
                </div>
            </dl>
        </div>

        {{-- Actions --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions</h3>
            <div class="space-y-2">
                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this category? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 font-medium">
                        Delete Category
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
