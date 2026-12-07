<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - LIVE FAST, DIE LAST.</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data class="m-0 bg-white text-black">
<div class="flex min-h-screen">
    <aside class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col bg-lfdl-black text-lfdl-white">
        <a href="{{ route('admin.dashboard') }}" class="px-7 py-8 font-display text-xl leading-[0.82] tracking-tight">
            LIVE FAST,<br>DIE LAST.
        </a>
        <nav class="flex-1 px-4 font-mono text-xs tracking-[0.12em]">
            @php
                $nav = [
                    'DASHBOARD' => ['route' => 'admin.dashboard', 'pattern' => 'admin'],
                    'SALES & ANALYTICS' => ['route' => 'admin.analytics', 'pattern' => 'admin.analytics'],
                    'PRODUCTS' => ['route' => 'admin.products.index', 'pattern' => 'admin.products.*'],
                    'INVENTORY' => ['route' => 'admin.inventory', 'pattern' => 'admin.inventory'],
                    'ORDERS' => ['route' => 'admin.orders.index', 'pattern' => 'admin.orders.*'],
                    'CUSTOMERS REPORTS' => ['route' => 'admin.reports', 'pattern' => 'admin.reports'],
                    'COMMUNITY' => ['route' => 'admin.community', 'pattern' => 'admin.community*'],
                    'LOOKBOOK' => ['route' => 'admin.lookbook', 'pattern' => 'admin.lookbook*'],
                ];
            @endphp
            @foreach ($nav as $label => $item)
                <a href="{{ route($item['route']) }}" class="block rounded-md px-3 py-3 {{ request()->routeIs($item['pattern']) ? 'bg-white text-black' : 'hover:bg-white/10' }}">{{ $label }}</a>
            @endforeach
            <div class="my-4 border-t border-white/30"></div>
            <a href="{{ route('admin.notifications') }}" class="block rounded-md px-3 py-3 {{ request()->routeIs('admin.notifications') ? 'bg-white text-black' : 'hover:bg-white/10' }}">NOTIFICATION</a>
            <a href="{{ route('admin.settings') }}" class="block rounded-md px-3 py-3 {{ request()->routeIs('admin.settings') ? 'bg-white text-black' : 'hover:bg-white/10' }}">SETTINGS</a>
        </nav>
        <div class="p-4">
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="w-full border border-white/40 px-4 py-3 font-mono text-xs tracking-widest hover:bg-white hover:text-black">LOG OUT</button>
            </form>
        </div>
    </aside>

    <main class="ml-64 min-h-screen flex-1 bg-white">
        <header class="flex h-24 items-center justify-between border-b border-black/10 px-8">
            <h1 class="font-mono text-sm font-bold tracking-[0.18em] uppercase">@yield('heading', 'Dashboard')</h1>
            <div class="flex items-center gap-3">
                @yield('header-actions')
                <div class="flex items-center gap-3 border-l border-black/15 pl-5">
                    <div class="text-right">
                        <p class="font-mono text-xs">{{ auth()->user()->email }}</p>
                        <p class="text-[10px] uppercase tracking-widest text-black/50">Administrator</p>
                    </div>
                    <div class="grid h-10 w-10 place-items-center rounded-full bg-black font-mono text-xs text-white">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                </div>
            </div>
        </header>
        <div class="p-8">
            @if (session('status'))
                <div class="mb-6 rounded-lg bg-[#EBEBEB] px-5 py-3 font-mono text-xs">{{ session('status') }}</div>
            @endif
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
