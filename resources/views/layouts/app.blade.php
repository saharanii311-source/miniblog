<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100 md:flex">
        @include('layouts.navigation')
        <div class="flex-1">
            <header class="bg-white shadow px-6 py-3 flex justify-between items-center">
                <span class="font-semibold">@yield('title', 'Dashboard')</span>
                <div class="flex items-center gap-3 text-sm">
                    <a href="{{ route('profile.edit') }}">{{ auth()->user()->name }} ({{ auth()->user()->role }})</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-600 hover:underline">Keluar</button>
                    </form>
                </div>
            </header>
            <main class="p-6">
                @include('partials.flash')
                @yield('content')
                {{ $slot ?? '' }}
            </main>
        </div>
    </div>
</body>
</html>
