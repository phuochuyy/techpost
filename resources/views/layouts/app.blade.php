<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-appearance="{{ $appearance ?? 'system' }}" @class(['dark' => ($appearance ?? 'system') === 'dark'])>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'TechPost'))</title>

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    @include('layouts.partials.appearance')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">
    <div class="min-h-screen flex flex-col">
        {{-- Header --}}
        <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    {{-- Logo --}}
                    <div class="flex items-center">
                        <a href="{{ route('home') }}" class="flex items-center space-x-2 hover:opacity-80 transition-opacity">
                            <img src="/logo.svg" alt="" class="h-8 w-8">
                            <span class="text-xl font-bold text-gray-900">{{ config('app.name', 'TechPost') }}</span>
                        </a>
                    </div>

                    {{-- Desktop Navigation --}}
                    <nav class="hidden lg:flex items-center space-x-1">
                        <a href="{{ route('home') }}" class="px-4 py-2 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg font-medium transition-colors {{ request()->routeIs('home') ? 'text-blue-600 bg-blue-50' : '' }}">
                            Home
                        </a>
                        
                        {{-- Categories Dropdown --}}
                        <div class="relative group" data-dropdown>
                            <button type="button" data-dropdown-button aria-expanded="false" aria-controls="categories-menu" class="px-4 py-2 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg font-medium transition-colors flex items-center space-x-1 {{ request()->routeIs('categories.*') ? 'text-blue-600 bg-blue-50' : '' }}">
                                <span>Categories</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div id="categories-menu" class="absolute left-0 mt-2 w-64 bg-white rounded-lg shadow-lg border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible group-data-open:opacity-100 group-data-open:visible transition-all duration-200">
                                <div class="p-2">
                                    @foreach($navCategories as $category)
                                    <a href="{{ route('categories.show', $category->slug) }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors">
                                        <div class="flex items-center justify-between">
                                            <span>{{ $category->name }}</span>
                                            <span class="text-xs text-gray-600 bg-gray-100 px-2 py-0.5 rounded-full">
                                                {{ $category->published_articles_count }}
                                            </span>
                                        </div>
                                    </a>
                                    @endforeach
                                    <div class="border-t border-gray-200 mt-2 pt-2">
                                        <a href="{{ route('categories.index') }}" class="block px-4 py-2 text-blue-600 hover:bg-blue-50 rounded-lg font-medium transition-colors">
                                            View All Categories →
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('search') }}" class="px-4 py-2 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg font-medium transition-colors {{ request()->routeIs('search') ? 'text-blue-600 bg-blue-50' : '' }}">
                            Search
                        </a>
                        <a href="{{ route('about') }}" class="px-4 py-2 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg font-medium transition-colors {{ request()->routeIs('about') ? 'text-blue-600 bg-blue-50' : '' }}">
                            About
                        </a>
                    </nav>

                    {{-- Search Bar (Desktop) --}}
                    <div class="hidden md:block lg:hidden">
                        <form action="{{ route('search') }}" method="GET" class="flex items-center">
                            <input 
                                type="text" 
                                name="q" 
                                value="{{ request('q') }}"
                                placeholder="Search..." 
                                class="px-3 py-2 border border-gray-300 rounded-l-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-48 text-sm"
                            >
                            <button 
                                type="submit" 
                                class="px-3 py-2 bg-blue-600 text-white rounded-r-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </button>
                        </form>
                    </div>

                    {{-- User Menu & Actions --}}
                    <div class="flex items-center space-x-3">
                        {{-- Search Icon (Mobile) --}}
                        <a 
                            href="{{ route('search') }}" 
                            class="lg:hidden p-2 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                            aria-label="Search"
                        >
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </a>

                        @auth
                            {{-- User Dropdown --}}
                            <div class="relative group" data-dropdown>
                                <button type="button" data-dropdown-button aria-expanded="false" aria-controls="user-menu" aria-label="Account menu" class="flex items-center space-x-2 px-3 py-2 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                    <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                    <span class="hidden md:block font-medium">{{ auth()->user()->name }}</span>
                                    <svg class="w-4 h-4 hidden md:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div id="user-menu" class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible group-data-open:opacity-100 group-data-open:visible transition-all duration-200">
                                    <div class="p-2">
                                        <div class="px-4 py-2 border-b border-gray-200 mb-2">
                                            <p class="font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                                            <p class="text-sm text-gray-500">{{ auth()->user()->email }}</p>
                                        </div>
                                        <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors">
                                            <div class="flex items-center space-x-2">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                                </svg>
                                                <span>Dashboard</span>
                                            </div>
                                        </a>
                                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors">
                                            <div class="flex items-center space-x-2">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                </svg>
                                                <span>Profile</span>
                                            </div>
                                        </a>
                                        <a href="{{ route('appearance.edit') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors">
                                            <div class="flex items-center space-x-2">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
                                                </svg>
                                                <span>Appearance</span>
                                            </div>
                                        </a>
                                        <div class="border-t border-gray-200 mt-2 pt-2">
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                                    <div class="flex items-center space-x-2">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                                        </svg>
                                                        <span>Logout</span>
                                                    </div>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="px-4 py-2 text-gray-700 hover:text-blue-600 font-medium transition-colors">
                                Login
                            </a>
                            <a href="{{ route('register') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium transition-colors">
                                Register
                            </a>
                        @endauth

                        {{-- Mobile Menu Button --}}
                        <button 
                            type="button"
                            id="mobile-menu-button"
                            aria-expanded="false"
                            aria-controls="mobile-menu"
                            class="lg:hidden p-2 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                            aria-label="Menu"
                        >
                            <svg id="menu-icon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                            <svg id="close-icon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Mobile Menu --}}
                <div id="mobile-menu" class="lg:hidden hidden border-t border-gray-200">
                    <div class="py-4 space-y-1">
                        <a href="{{ route('home') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors {{ request()->routeIs('home') ? 'bg-blue-50 text-blue-600' : '' }}">
                            Home
                        </a>
                        <div class="px-4 py-2">
                            <button type="button" class="w-full flex items-center justify-between text-gray-700 hover:text-blue-600" id="mobile-categories-toggle" aria-expanded="false" aria-controls="mobile-categories">
                                <span>Categories</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div id="mobile-categories" class="hidden mt-2 pl-4 space-y-1">
                                @foreach($navCategories as $category)
                                <a href="{{ route('categories.show', $category->slug) }}" class="block px-4 py-2 text-gray-600 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors">
                                    {{ $category->name }} ({{ $category->published_articles_count }})
                                </a>
                                @endforeach
                                <a href="{{ route('categories.index') }}" class="block px-4 py-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                    View All Categories →
                                </a>
                            </div>
                        </div>
                        <a href="{{ route('search') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors {{ request()->routeIs('search') ? 'bg-blue-50 text-blue-600' : '' }}">
                            Search
                        </a>
                        <a href="{{ route('about') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors {{ request()->routeIs('about') ? 'bg-blue-50 text-blue-600' : '' }}">
                            About
                        </a>
                        @auth
                        <div class="border-t border-gray-200 pt-2 mt-2">
                            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors">
                                Dashboard
                            </a>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors">
                                Profile
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                    Logout
                                </button>
                            </form>
                        </div>
                        @else
                        <div class="border-t border-gray-200 pt-2 mt-2">
                            <a href="{{ route('login') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors">
                                Login
                            </a>
                            <a href="{{ route('register') }}" class="block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-center">
                                Register
                            </a>
                        </div>
                        @endauth
                    </div>
                </div>
            </div>
        </header>

        {{-- Main Content --}}
        <main class="flex-1">
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer class="bg-white border-t border-gray-200 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">About</h3>
                        <p class="text-gray-600">{{ config('app.name') }} - Your source for the latest technology news and articles.</p>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Links</h3>
                        <ul class="space-y-2">
                            <li><a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900">Home</a></li>
                            <li><a href="{{ route('categories.index') }}" class="text-gray-600 hover:text-gray-900">Categories</a></li>
                            <li><a href="{{ route('search') }}" class="text-gray-600 hover:text-gray-900">Search</a></li>
                            <li><a href="{{ route('about') }}" class="text-gray-600 hover:text-gray-900">About</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Account</h3>
                        <ul class="space-y-2">
                            @auth
                            <li><a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900">Dashboard</a></li>
                            <li><a href="{{ route('profile.edit') }}" class="text-gray-600 hover:text-gray-900">Settings</a></li>
                            @else
                            <li><a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900">Login</a></li>
                            <li><a href="{{ route('register') }}" class="text-gray-600 hover:text-gray-900">Register</a></li>
                            @endauth
                        </ul>
                    </div>
                </div>
                <div class="mt-8 pt-8 border-t border-gray-200 text-center text-gray-600">
                    <p>&copy; {{ date('Y') }} {{ config('app.name', 'TechPost') }}. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
