@extends('layouts.app')

@section('title', 'Appearance Settings - ' . config('app.name'))

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Appearance Settings</h1>

    @include('settings.partials.nav')

    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold text-gray-900">Theme</h2>
        <p class="mt-2 text-gray-600">Your choice is saved in this browser.</p>

        <form method="POST" action="{{ route('appearance.update') }}" class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
            @csrf
            @method('PUT')

            @foreach([
                'light' => ['Light', 'Always use the light theme.'],
                'dark' => ['Dark', 'Always use the dark theme.'],
                'system' => ['System', 'Match your device settings.'],
            ] as $value => [$label, $description])
                <button
                    type="submit"
                    name="appearance"
                    value="{{ $value }}"
                    aria-pressed="{{ $appearance === $value ? 'true' : 'false' }}"
                    @class([
                        'p-4 text-left border-2 rounded-lg transition-colors',
                        'border-blue-600 bg-blue-50' => $appearance === $value,
                        'border-gray-200 hover:border-gray-300' => $appearance !== $value,
                    ])
                >
                    <span class="block font-medium text-gray-900">{{ $label }}</span>
                    <span class="block mt-1 text-sm text-gray-600">{{ $description }}</span>
                </button>
            @endforeach
        </form>

        @error('appearance')
            <p class="mt-4 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
@endsection
