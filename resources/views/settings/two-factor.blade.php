@extends('layouts.app')

@section('title', 'Two-Factor Authentication - ' . config('app.name'))

@php
    $codesJustIssued = in_array(session('status'), [
        \Laravel\Fortify\Fortify::TWO_FACTOR_AUTHENTICATION_CONFIRMED,
        \Laravel\Fortify\Fortify::RECOVERY_CODES_GENERATED,
    ], true);
@endphp

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Two-Factor Authentication</h1>

    @include('settings.partials.nav')

    @if($codesJustIssued)
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6" role="status">
        @if(session('status') === \Laravel\Fortify\Fortify::RECOVERY_CODES_GENERATED)
            New recovery codes generated. Your old codes no longer work.
        @else
            Two-factor authentication is now on. Save your recovery codes before you leave this page.
        @endif
    </div>
    @elseif(session('status') === \Laravel\Fortify\Fortify::TWO_FACTOR_AUTHENTICATION_DISABLED)
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6" role="status">
        Two-factor authentication is off.
    </div>
    @endif

    <div class="bg-white rounded-lg shadow-md p-6">
        @if($twoFactorEnabled)
            <h2 class="text-xl font-semibold text-gray-900">Two-factor authentication is on</h2>
            <p class="mt-2 text-gray-600">You will be asked for a code from your authenticator app each time you log in.</p>

            <details class="mt-6 border border-gray-200 rounded-lg" @if($codesJustIssued) open @endif>
                <summary class="px-4 py-3 cursor-pointer font-medium text-gray-900">Recovery codes</summary>
                <div class="px-4 pb-4">
                    <p class="text-sm text-gray-600">Use one of these codes to log in if you lose your device. Each code works once, so keep them somewhere safe.</p>
                    <ul class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-2 bg-gray-50 rounded-lg p-4 font-mono text-sm text-gray-900">
                        @foreach($recoveryCodes as $code)
                            <li>{{ $code }}</li>
                        @endforeach
                    </ul>
                    <form method="POST" action="{{ route('two-factor.regenerate-recovery-codes') }}" class="mt-4" onsubmit="return confirm('Generate new recovery codes? Your current codes will stop working.');">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-sm font-medium">Generate new codes</button>
                    </form>
                </div>
            </details>

            <form method="POST" action="{{ route('two-factor.disable') }}" class="mt-6" onsubmit="return confirm('Turn off two-factor authentication?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium">Turn off</button>
            </form>
        @elseif($setupPending)
            <h2 class="text-xl font-semibold text-gray-900">Finish setting up</h2>
            <p class="mt-2 text-gray-600">Scan this QR code with an authenticator app, then enter the 6-digit code it shows. Reloading this page cancels the setup.</p>

            <div class="mt-6 flex flex-col sm:flex-row sm:items-start gap-6">
                {{-- Stays white in dark mode so that the code can be scanned. --}}
                <div class="shrink-0 self-start p-4 bg-[#fff] border border-gray-200 rounded-lg">{!! $qrCode !!}</div>

                <div class="flex-1 min-w-0">
                    <p class="text-sm text-gray-600">Can't scan it? Enter this key in your app instead:</p>
                    <p id="two-factor-secret" class="mt-1 font-mono text-sm text-gray-900 break-all">{{ $secretKey }}</p>

                    <form method="POST" action="{{ route('two-factor.confirm') }}" class="mt-6">
                        @csrf
                        <label for="code" class="block text-sm font-medium text-gray-700 mb-2">Authentication code</label>
                        <input type="text" name="code" id="code" required autofocus inputmode="numeric" autocomplete="one-time-code" maxlength="6"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @error('code', 'confirmTwoFactorAuthentication')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <button type="submit" class="mt-4 bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-medium">Confirm</button>
                    </form>

                    <form method="POST" action="{{ route('two-factor.disable') }}" class="mt-3">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-gray-600 hover:text-gray-900 font-medium">Cancel setup</button>
                    </form>
                </div>
            </div>
        @else
            <h2 class="text-xl font-semibold text-gray-900">Two-factor authentication is off</h2>
            <p class="mt-2 text-gray-600">Protect your account with a code from an authenticator app, in addition to your password.</p>

            <form method="POST" action="{{ route('two-factor.enable') }}" class="mt-6">
                @csrf
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-medium">Turn on</button>
            </form>
        @endif
    </div>
</div>
@endsection
