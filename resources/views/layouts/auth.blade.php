<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LIVE FAST, DIE LAST.')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;500;600;700&family=Space+Mono:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-lfdl-black text-lfdl-white selection:bg-lfdl-white selection:text-lfdl-black">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">
        {{-- Left Half: Pure Black Form Column --}}
        <div class="flex flex-col justify-center px-8 sm:px-16 lg:px-20 xl:px-28 py-12 bg-lfdl-black">
            <div class="w-full max-w-sm mx-auto lg:mx-0">
                @yield('content')
            </div>
        </div>

        {{-- Right Half: Full-Height Editorial Visual --}}
        <div class="hidden lg:block relative bg-lfdl-surface overflow-hidden">
            <img src="/images/gif.gif"
                 alt="Live Fast, Die Last Anorak"
                 class="absolute inset-0 w-full h-full object-cover object-center">
        </div>
    </div>
</body>
</html>