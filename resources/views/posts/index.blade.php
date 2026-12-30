@extends('layouts.app')
@section('title', auth()->user()->role === 'admin' ? 'Semua Artikel' : 'Artikel Saya')
@section('content')
<div class="bg-white rounded shadow p-4 overflow-x-auto">
  <div class="flex justify-between mb-3">
    <h2 class="font-bold">Daftar Artikel</h2>
    <a href="{{ route('posts.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded text-sm">+ Artikel Baru</a>
  </div>
  <table class="w-full text-sm text-left">
    <thead class="bg-slate-100">
      <tr>
        <th class="p-2">Judul</th>
        <th class="p-2">Kategori</th>
        <th class="p-2">Penulis</th>
        <th class="p-2">Status</th>
        <th class="p-2 text-center">Aksi</th>
      </tr>
    </thead>
    <tbody>
    @forelse($posts as $p)
      <tr class="border-t">
        <td class="p-2">{{ $p->judul }}</td>
        <td class="p-2">{{ $p->category->nama_kategori }}</td>
        <td class="p-2">{{ $p->user->name }}</td>
        <td class="p-2"><span class="px-2 py-0.5 rounded text-xs {{ $p->status === 'publish' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">{{ $p->status }}</span></td>
        <td class="p-2 whitespace-nowrap">
          <div class="flex items-center justify-center gap-3">
            <a href="{{ route('posts.show', $p) }}" class="text-slate-600 hover:text-blue-600">Lihat</a>
            <a href="{{ route('posts.edit', $p) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
            <form method="POST" action="{{ route('posts.destroy', $p) }}" class="inline" onsubmit="return confirm('Pindahkan ke Trash?')">
              @csrf @method('DELETE')
              <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
            </form>
          </div>
        </td>
      </tr>
    @empty
      <tr><td colspan="5" class="p-4 text-center text-slate-500">Belum ada artikel.</td></tr>
    @endforelse
    </tbody>
  </table>
  <div class="mt-4">{{ $posts->links() }}</div>
</div>
@endsection
