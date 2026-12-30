@php($isEdit = isset($post))
<form method="POST" action="{{ $isEdit ? route('posts.update', $post) : route('posts.store') }}" class="bg-white rounded shadow p-4 max-w-3xl space-y-3">
    @csrf
    @if ($isEdit) @method('PUT') @endif
    <div>
        <label class="block mb-1">Judul (minimal 10 karakter)</label>
        <input name="judul" value="{{ old('judul', $post->judul ?? '') }}" required class="w-full rounded border-gray-300">
    </div>
    <div>
        <label class="block mb-1">Kategori</label>
        <select name="category_id" required class="w-full rounded border-gray-300">
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $post->category_id ?? '') == $c->id)>{{ $c->nama_kategori }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block mb-1">Konten</label>
        <textarea name="konten" rows="8" required class="w-full rounded border-gray-300">{{ old('konten', $post->konten ?? '') }}</textarea>
    </div>
    <div>
        <label class="block mb-1">Status</label>
        <select name="status" class="w-full rounded border-gray-300">
            @foreach (['draft', 'publish'] as $s)
                <option value="{{ $s }}" @selected(old('status', $post->status ?? 'draft') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
</form>
