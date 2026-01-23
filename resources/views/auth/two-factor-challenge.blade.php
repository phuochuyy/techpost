@extends('layouts.public')

@section('title', 'Two Factor Challenge - ' . config('app.name'))

@section('content')
<div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-lg shadow-md p-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Two Factor Authentication</h1>

        <form method="POST" action="{{ route('two-factor.login') }}">
            @csrf

            <div class="mb-6">
                <label for="code" class="block text-sm font-medium text-gray-700 mb-2">Code</label>
                <input type="text" name="code" id="code" autofocus
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('code') border-red-500 @enderror">
                @error('code')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="recovery_code" class="block text-sm font-medium text-gray-700 mb-2">Recovery Code</label>
                <input type="text" name="recovery_code" id="recovery_code"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('recovery_code') border-red-500 @enderror">
                @error('recovery_code')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-medium">
                Verify
            </button>
        </form>
    </div>
</div>
@endsection
