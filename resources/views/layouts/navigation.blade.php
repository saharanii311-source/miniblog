<aside class="bg-slate-800 text-slate-200 md:w-60 md:min-h-screen p-4">
    <div class="font-bold text-white text-lg mb-4">PORTAL BERITA &amp; BLOG</div>
    <nav class="text-sm space-y-1">
        <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'hover:bg-slate-700' }}">Dashboard</a>
        <a href="{{ route('posts.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('posts.index') ? 'bg-blue-600 text-white' : 'hover:bg-slate-700' }}">Artikel</a>
        <a href="{{ route('posts.create') }}" class="block px-3 py-2 rounded {{ request()->routeIs('posts.create') ? 'bg-blue-600 text-white' : 'hover:bg-slate-700' }}">Tambah Artikel</a>
        <a href="{{ route('posts.trash') }}" class="block px-3 py-2 rounded {{ request()->routeIs('posts.trash') ? 'bg-blue-600 text-white' : 'hover:bg-slate-700' }}">Trash</a>

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('categories.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('categories.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-700' }}">Kategori</a>
            <a href="{{ route('users.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('users.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-700' }}">Kelola Penulis</a>
        @endif

        <a href="{{ route('home') }}" class="block px-3 py-2 rounded {{ request()->routeIs('home') ? 'bg-blue-600 text-white' : 'hover:bg-slate-700' }}">Lihat Situs</a>
    </nav>
</aside>
