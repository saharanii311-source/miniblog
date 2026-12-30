<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
         <title>@yield('title', 'Portal Berita & Blog Kampus')</title>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-gray-100 font-sans text-gray-900 antialiased">
        <header class="bg-white shadow">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-2 px-4 py-4">
                <a href="{{ route('home') }}" class="text-xl font-bold">
                    PORTAL BERITA &amp; BLOG KAMPUS
                </a>

                <nav class="flex items-center gap-4 text-sm" aria-label="Navigasi utama">
                    <a href="{{ route('home') }}" class="hover:text-blue-900">Berita</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded bg-blue-900 px-3 py-1 text-white">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-blue-900">Login</a>
                        <a href="{{ route('register') }}" class="rounded bg-blue-900 px-3 py-1 text-white">Daftar</a>
                    @endauth
                </nav>
            </div>
        </header>

        <main class="mx-auto w-full max-w-6xl px-4 py-8">
            <div class="mx-auto w-full max-w-md overflow-hidden rounded-lg bg-white px-6 py-4 shadow-md">
                {{ $slot ?? ''}}
                @yield('content')
            </div>
        </main>
    </body>
</html>
