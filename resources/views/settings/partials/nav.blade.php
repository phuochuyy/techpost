<nav class="mb-8 border-b border-gray-200 overflow-x-auto" aria-label="Settings">
    <div class="flex space-x-6">
        @foreach([
            'profile.edit' => 'Profile',
            'user-password.edit' => 'Password',
            'two-factor.show' => 'Two-Factor',
            'appearance.edit' => 'Appearance',
        ] as $route => $label)
            <a
                href="{{ route($route) }}"
                @if(request()->routeIs($route)) aria-current="page" @endif
                @class([
                    'pb-3 border-b-2 font-medium whitespace-nowrap',
                    'border-blue-600 text-blue-600' => request()->routeIs($route),
                    'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' => ! request()->routeIs($route),
                ])
            >{{ $label }}</a>
        @endforeach
    </div>
</nav>
