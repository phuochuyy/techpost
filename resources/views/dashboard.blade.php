@extends('layouts.public')

@section('title', 'Dashboard - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
        <p class="text-gray-600 mt-2">Welcome back, {{ auth()->user()->name }}!</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Your Articles</h3>
            <p class="text-3xl font-bold text-blue-600">{{ auth()->user()->articles()->count() }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Your Comments</h3>
            <p class="text-3xl font-bold text-green-600">{{ auth()->user()->comments()->count() }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Settings</h3>
            <a href="{{ route('profile.edit') }}" class="text-blue-600 hover:text-blue-700 font-medium">Manage Profile</a>
        </div>
    </div>
</div>
@endsection
