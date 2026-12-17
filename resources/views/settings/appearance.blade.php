@extends('layouts.app')

@section('title', 'Appearance Settings - ' . config('app.name'))

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Appearance Settings</h1>

    @include('settings.partials.nav')

    <div class="bg-white rounded-lg shadow-md p-6">
        <p class="text-gray-600">Appearance settings coming soon...</p>
    </div>
</div>
@endsection
