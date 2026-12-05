<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('LFDLfavicon.png') }}" type="image/x-icon">
    <title>{{ $title ?? 'LFDL' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="storefront-shell">
    <header class="storefront-header">
        <a class="storefront-logo" href="{{ route('home') }}" aria-label="LFDL home">
            <span class="storefront-logo-mark">L</span>
            <span>LFDL</span>
        </a>
        <nav class="storefront-nav" aria-label="Primary navigation">
            <a class="{{ request()->routeIs('lookbook') ? 'active' : '' }}" href="{{ route('lookbook') }}">Lookbook</a>
            <a class="{{ request()->routeIs('shop') ? 'active' : '' }}" href="{{ route('shop') }}">Shop</a>
            <a class="{{ request()->routeIs('community') ? 'active' : '' }}" href="{{ route('community') }}">Community</a>
            <a class="{{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact us</a>
        </nav>
        <div class="storefront-actions">
            <a class="storefront-cart-link" href="{{ route('cart.index') }}" aria-label="Shopping cart">
                Cart <span>{{ array_sum(session('cart', [])) }}</span>
            </a>
            <a class="storefront-account" href="{{ auth()->check() ? route('dashboard') : route('login') }}">
                {{ auth()->check() ? 'Account' : 'Sign in' }}
            </a>
        </div>
    </header>

    <main>
        @if (session('status'))
            <div class="storefront-notice">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="storefront-notice storefront-notice-error">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="storefront-footer">
        <span>LFDL / Made for everyday movement</span>
        <a href="{{ route('contact') }}">Get in touch</a>
    </footer>
</body>
</html>
