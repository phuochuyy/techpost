@extends('layouts.public')

@section('title', 'Two Factor Authentication - ' . config('app.name'))

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Two Factor Authentication</h1>

    <div class="bg-white rounded-lg shadow-md p-6">
        @if($twoFactorEnabled)
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                Two factor authentication is enabled.
            </div>
        @else
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-6">
                Two factor authentication is not enabled.
            </div>
        @endif

        <p class="text-gray-600">Two factor authentication settings coming soon...</p>
    </div>
</div>
@endsection
