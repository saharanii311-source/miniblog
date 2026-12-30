@extends('layouts.public')
@section('content')
@if($headline)
<a href="{{ route('posts.show', $headline) }}" class="block bg-blue-900 text-white rounded p-5 mb-6">
	<div class="text-xl md:text-2xl font-bold">{{ $headline->judul }}</div>
	<div class="text-xs mt-1">Dipublikasikan oleh: <b>{{ $headline->user->name }}</b> | {{ $headline->created_at->translatedFormat('d F Y') }} | Kategori: <b>{{ $headline->category->nama_kategori }}</b></div>
</a>
@endif
<div class="grid md:grid-cols-3 gap-6">
	<div class="md:col-span-2">
		<h2 class="font-bold mb-3">ARTIKEL TERBARU</h2>
		<div class="grid sm:grid-cols-2 gap-4">
			@forelse($posts as $p)
			<div class="bg-white rounded shadow p-4">
				<div class="bg-slate-200 h-24 rounded mb-2 flex items-center justify-center text-slate-500 text-2xl">&lt;/&gt;</div>
				<div class="font-semibold">{{ $p->judul }}</div>
				<div class="text-xs text-slate-500">Oleh: {{ $p->user->name }} | {{ $p->created_at->format('d M Y') }} | {{ $p->category->nama_kategori }}</div>
				<p class="text-sm mt-1">{{ Str::limit(strip_tags($p->konten), 90) }}</p>
				<a href="{{ route('posts.show', $p) }}" class="text-blue-800 text-sm font-semibold">Baca Selengkapnya &rarr;</a>
			</div>
			@empty
			<p class="text-slate-500">Belum ada artikel.</p>
			@endforelse
		</div>
		<div class="mt-4">{{ $posts->links() }}</div>
	</div>
	<aside class="space-y-6">
		<div class="bg-white rounded shadow p-4">
			<h3 class="font-bold mb-2">PENCARIAN ARTIKEL</h3>
			<form method="GET" class="flex gap-2">
				<input name="q" value="{{ request('q') }}" placeholder="Cari artikel..." class="border rounded px-2 py-1 w-full text-sm">
				<button class="bg-blue-900 text-white px-3 rounded">Cari</button>
			</form>
		</div>
		<div class="bg-white rounded shadow p-4">
			<h3 class="font-bold mb-2">KATEGORI PILIHAN</h3>
			<ul class="text-sm space-y-1">
				@foreach($categories as $c)
				<li><a class="text-blue-800 font-semibold" href="{{ route('home', ['category' => $c->id]) }}">{{ $c->nama_kategori }}</a> ({{ $c->posts_count }})</li>
				@endforeach
			</ul>
		</div>
	</aside>
</div>
@endsection