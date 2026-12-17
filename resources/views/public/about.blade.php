@extends('layouts.app')

@section('title', 'About - ' . config('app.name'))

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-lg shadow-md p-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-6">About {{ config('app.name') }}</h1>

        <div class="space-y-4 text-lg text-gray-700">
            <p>
                {{ config('app.name') }} publishes articles about software, programming, security and the tools
                developers use every day.
            </p>
            <p>
                Articles are written and reviewed by our editors and authors. Browse them by
                <a href="{{ route('categories.index') }}" class="text-blue-600 hover:text-blue-800 underline">category</a>,
                or use <a href="{{ route('search') }}" class="text-blue-600 hover:text-blue-800 underline">search</a>
                to find a topic.
            </p>
            <p>
                Readers with an account can join the discussion below each article. New comments are checked
                by a moderator before they appear.
            </p>
        </div>

        @guest
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('register') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">Create an account</a>
            <a href="{{ route('login') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">Log in</a>
        </div>
        @endguest
    </div>
</div>
@endsection
