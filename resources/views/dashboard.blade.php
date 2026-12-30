@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="grid gap-6 sm:grid-cols-3">
    @foreach (['Artikel Tayang' => $totalArtikelTayang, 'Draft' => $totalDraft, 'Penulis Aktif' => $totalPenulisAktif] as $label => $angka)
        <div class="rounded-lg bg-white p-6 shadow">
            <div class="text-sm text-gray-500">{{ $label }}</div>
            <div class="text-3xl font-semibold">{{ $angka }}</div>
        </div>
    @endforeach
</div>
@endsection
