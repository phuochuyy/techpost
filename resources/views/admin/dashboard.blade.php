@extends('layouts.admin')

@section('title', 'Dashboard - Admin')

@php
use Illuminate\Support\Str;
@endphp

@section('page-title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    {{-- Stats Cards --}}
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Total Articles</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ \App\Models\Article::count() }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Published Articles</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ \App\Models\Article::where('status', 'published')->count() }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Total Comments</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ \App\Models\Comment::count() }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Pending Comments</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ \App\Models\Comment::where('is_approved', false)->count() }}</p>
            </div>
            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Recent Articles --}}
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Recent Articles</h2>
        </div>
        <div class="p-6">
            @php
                $recentArticles = \App\Models\Article::latest()->limit(5)->get();
            @endphp
            @if($recentArticles->isEmpty())
                <p class="text-gray-500">No articles yet.</p>
            @else
                <div class="space-y-4">
                    @foreach($recentArticles as $article)
                    <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                        <div class="flex-1">
                            <a href="{{ route('admin.articles.show', $article) }}" class="font-medium text-gray-900 hover:text-blue-600">
                                {{ $article->title }}
                            </a>
                            <p class="text-sm text-gray-500 mt-1">
                                {{ $article->created_at->diffForHumans() }} • 
                                <span class="capitalize">{{ $article->status }}</span>
                            </p>
                        </div>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                            {{ $article->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $article->status }}
                        </span>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Pending Comments --}}
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">Pending Comments</h2>
            @can('view comments')
            <a href="{{ route('admin.comments.index', ['status' => 'pending']) }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">View all</a>
            @endcan
        </div>
        <div class="p-6">
            @php
                $pendingComments = \App\Models\Comment::with('user')->pending()->latest()->limit(5)->get();
            @endphp
            @if($pendingComments->isEmpty())
                <p class="text-gray-500">No pending comments.</p>
            @else
                <div class="space-y-4">
                    @foreach($pendingComments as $comment)
                    <div class="py-3 border-b border-gray-100 last:border-0">
                        <p class="text-sm text-gray-900 line-clamp-2">{{ Str::limit($comment->content, 100) }}</p>
                        <p class="text-xs text-gray-500 mt-1">
                            By {{ $comment->user->name }} • {{ $comment->created_at->diffForHumans() }}
                        </p>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
