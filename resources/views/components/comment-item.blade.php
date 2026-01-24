@php
    $isOwner = auth()->check() && $comment->user_id === auth()->id();
@endphp

<div class="comment-item" id="comment-{{ $comment->id }}">
    <div class="flex items-start space-x-4">
        {{-- Avatar --}}
        <div class="shrink-0">
            <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-semibold">
                {{ strtoupper(substr($comment->user->name, 0, 1)) }}
            </div>
        </div>

        {{-- Comment Content --}}
        <div class="flex-1">
            <div class="bg-gray-50 rounded-lg p-4">
                {{-- Comment Header --}}
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center space-x-2">
                        <span class="font-semibold text-gray-900">{{ $comment->user->name }}</span>
                        <span class="text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                    </div>
                    @if($isOwner)
                    <div class="flex items-center space-x-2">
                        <button
                            type="button"
                            data-comment-id="{{ $comment->id }}"
                            onclick="toggleEditForm(parseInt(this.dataset.commentId, 10))"
                            class="text-sm text-blue-600 hover:text-blue-800 font-medium"
                        >
                            Edit
                        </button>
                        <form
                            action="{{ route('comments.destroy', [$article, $comment]) }}"
                            method="POST"
                            class="inline"
                            onsubmit="return confirm('Are you sure you want to delete this comment?');"
                        >
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="text-sm text-red-600 hover:text-red-800 font-medium"
                            >
                                Delete
                            </button>
                        </form>
                    </div>
                    @endif
                </div>

                {{-- Comment Body (View Mode) --}}
                <div id="comment-view-{{ $comment->id }}">
                    <p class="text-gray-700 whitespace-pre-wrap">{{ $comment->content }}</p>
                </div>

                {{-- Comment Edit Form --}}
                @if($isOwner)
                <div id="comment-edit-{{ $comment->id }}" class="hidden mt-4">
                    <form action="{{ route('comments.update', [$article, $comment]) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <textarea
                            name="content"
                            rows="3"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >{{ $comment->content }}</textarea>
                        <div class="mt-2 flex items-center space-x-2">
                            <button
                                type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium"
                            >
                                Update
                            </button>
                            <button
                                type="button"
                                data-comment-id="{{ $comment->id }}"
                                onclick="toggleEditForm(parseInt(this.dataset.commentId, 10))"
                                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-sm font-medium"
                            >
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
                @endif

                {{-- Reply Button --}}
                @auth
                <div class="mt-3">
                    <button
                        type="button"
                        data-comment-id="{{ $comment->id }}"
                        onclick="toggleReplyForm(parseInt(this.dataset.commentId, 10))"
                        class="text-sm text-blue-600 hover:text-blue-800 font-medium"
                    >
                        Reply
                    </button>
                </div>
                @endauth
            </div>

            {{-- Reply Form --}}
            @auth
            <div id="reply-form-{{ $comment->id }}" class="hidden mt-4 ml-4">
                <form action="{{ route('comments.store', $article) }}" method="POST">
                    @csrf
                    <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                    <div class="mb-2">
                        <textarea
                            name="content"
                            rows="3"
                            required
                            placeholder="Write your reply here..."
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        ></textarea>
                    </div>
                    <div class="flex items-center space-x-2">
                        <button
                            type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium"
                        >
                            Post Reply
                        </button>
                        <button
                            type="button"
                            data-comment-id="{{ $comment->id }}"
                            onclick="toggleReplyForm(parseInt(this.dataset.commentId, 10))"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-sm font-medium"
                        >
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
            @endauth

            {{-- Nested Replies --}}
            @if($comment->approvedReplies->isNotEmpty())
                <div class="mt-4 ml-4 space-y-4 border-l-2 border-gray-200 pl-4">
                    @foreach($comment->approvedReplies as $reply)
                        @include('components.comment-item', ['comment' => $reply, 'article' => $article, 'level' => $level + 1])
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

