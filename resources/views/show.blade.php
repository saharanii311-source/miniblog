@extends('layouts.public')
@section('title', $post->judul)
@section('content')
<article class="bg-white rounded shadow p-6 max-w-3xl mx-auto">
  <h1 class="text-2xl font-bold">{{ $post->judul }}</h1>
  <div class="text-xs text-slate-500 mb-4">Oleh {{ $post->user->name }} | {{ $post->created_at->format('d M Y') }} | {{ $post->category->nama_kategori }}</div>
  <div class="whitespace-pre-line">{{ $post->konten }}</div>
  <a href="{{ route('home') }}" class="inline-block mt-4 text-blue-800">&larr; Kembali</a>
</article>
@endsection