@extends('layouts.admin')

@section('title', 'Comments - Admin')

@section('page-title', 'Comments')

@section('content')
{{-- Filters --}}
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <form method="GET" action="{{ route('admin.comments.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @if($article)
            <input type="hidden" name="article_id" value="{{ $article->id }}">
        @endif

        <div>
            <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Search</label>
            <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Search by content or author..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
            <select name="status" id="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="">All Statuses</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                <option value="approved" @selected(request('status') === 'approved')>Approved</option>
            </select>
        </div>

        <div class="flex items-end">
            <button type="submit" class="w-full bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 font-medium">Filter</button>
        </div>
    </form>

    @if($article)
        <p class="mt-4 text-sm text-gray-600">
            Showing comments on <span class="font-medium text-gray-900">{{ $article->title }}</span>.
            <a href="{{ route('admin.comments.index', request()->only(['search', 'status'])) }}" class="text-blue-600 hover:text-blue-800 font-medium">Show all articles</a>
        </p>
    @endif
</div>

{{-- Comments Table --}}
<div class="bg-white rounded-lg shadow overflow-hidden">
    @if($comments->isEmpty())
        <div class="p-12 text-center">
            <h3 class="text-sm font-medium text-gray-900">No comments</h3>
            <p class="mt-1 text-sm text-gray-500">There are no comments matching these filters.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Comment</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Article</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($comments as $comment)
                    <tr class="hover:bg-gray-50 align-top">
                        <td class="px-6 py-4">
                            <p class="text-xs text-gray-500">
                                <span class="font-medium text-gray-900">{{ $comment->user->name }}</span>
                                • {{ $comment->created_at->diffForHumans() }}
                                @if($comment->parent_id)
                                    • Reply
                                @endif
                            </p>
                            <p class="text-sm text-gray-700 mt-1 whitespace-pre-line break-words">{{ $comment->content }}</p>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            @if($comment->article)
                                <a href="{{ route('admin.articles.show', $comment->article) }}" class="text-gray-900 hover:text-blue-600">{{ $comment->article->title }}</a>
                            @else
                                <span class="text-gray-400">Deleted article</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $comment->is_approved ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ $comment->is_approved ? 'Approved' : 'Pending' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end space-x-4">
                                @if($comment->is_approved)
                                    @can('reject', $comment)
                                    <form action="{{ route('admin.comments.reject', $comment) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-yellow-700 hover:text-yellow-900">Unapprove</button>
                                    </form>
                                    @endcan
                                @else
                                    @can('approve', $comment)
                                    <form action="{{ route('admin.comments.approve', $comment) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-green-700 hover:text-green-900">Approve</button>
                                    </form>
                                    @endcan
                                @endif
                                @can('delete', $comment)
                                <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this comment?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $comments->links() }}
        </div>
    @endif
</div>
@endsection
