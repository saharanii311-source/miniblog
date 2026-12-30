@extends('layouts.app')
@section('title', $category->exists ? 'Edit Kategori' : 'Tambah Kategori')
@section('content')
<form method="POST" action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}" class="bg-white rounded shadow p-4 max-w-xl">
    @csrf
    @if ($category->exists) @method('PUT') @endif
    <label class="block mb-1">Nama Kategori</label>
    <input name="nama_kategori" value="{{ old('nama_kategori', $category->nama_kategori) }}" required class="w-full rounded border-gray-300 mb-3">
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
</form>
@endsection
