@extends('layouts.app')
@section('title', 'Kelola Penulis')
@section('content')
<div class="bg-white rounded shadow p-4 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-100"><tr><th class="p-2">Nama</th><th class="p-2">Email</th><th class="p-2">Peran</th><th class="p-2">Status</th><th class="p-2">Aksi</th></tr></thead>
        <tbody>
        @foreach ($users as $user)
            <tr class="border-t">
                <td class="p-2">{{ $user->name }}</td><td class="p-2">{{ $user->email }}</td><td class="p-2">{{ $user->role }}</td>
                <td class="p-2">{{ $user->is_active ? 'Aktif' : 'Diblokir' }}</td>
                <td class="p-2">
                    @if ($user->id !== auth()->id())
                        <form method="POST" action="{{ route('users.toggle', $user) }}">@csrf @method('PATCH')<button class="text-blue-600">{{ $user->is_active ? 'Blokir' : 'Aktifkan' }}</button></form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div class="mt-3">{{ $users->links() }}</div>
</div>
@endsection
