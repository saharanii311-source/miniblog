@extends('layouts.app')
@section('title', 'Trash')
@section('content')
<div class="bg-white rounded shadow p-4">
    @forelse ($posts as $p)
        <div class="flex justify-between border-b py-2">
            <span>{{ $p->judul }} ({{ $p->user->name }})</span>
            <div class="flex gap-3">
                <form method="POST" action="{{ route('posts.restore', $p->id) }}">@csrf @method('PATCH')<button class="text-blue-600">Pulihkan</button></form>
                <form method="POST" action="{{ route('posts.force-delete', $p->id) }}" onsubmit="return confirm('Hapus permanen?')">@csrf @method('DELETE')<button class="text-red-600">Hapus permanen</button></form>
            </div>
        </div>
    @empty
        <p class="text-gray-500">Trash kosong.</p>
    @endforelse
    <div class="mt-3">{{ $posts->links() }}</div>
</div>
@endsection
