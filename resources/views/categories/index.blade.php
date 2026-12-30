@extends('layouts.app')
@section('title', 'Kategori')
@section('content')
<div class="bg-white rounded shadow p-4 max-w-3xl">
  <div class="flex justify-between mb-3"><h2 class="font-bold">Daftar Kategori</h2>
    <a href="{{ route('categories.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded text-sm">+ Kategori</a></div>
  <table class="w-full text-sm text-left">
    <thead class="bg-slate-100"><tr><th class="p-2">Nama</th><th class="p-2">Slug</th><th class="p-2">Artikel</th><th class="p-2">Aksi</th></tr></thead>
    <tbody>
    @foreach($categories as $c)
      <tr class="border-t"><td class="p-2">{{ $c->nama_kategori }}</td><td class="p-2">{{ $c->slug }}</td><td class="p-2">{{ $c->posts_count }}</td>
        <td class="p-2"><a href="{{ route('categories.edit', $c) }}" class="text-blue-600">Edit</a>
          <form method="POST" action="{{ route('categories.destroy', $c) }}" class="inline" onsubmit="return confirm('Hapus kategori?')">@csrf @method('DELETE')<button class="text-red-600 ml-2">Hapus</button></form></td></tr>
    @endforeach
    </tbody>
  </table>
</div>
@endsection
