<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   private function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'judul' => ['required', 'string', 'min:10', 'max:255'],
            'konten' => ['required', 'string'],
            'status' => ['required', 'in:draft,publish'],
        ];
    }

    // Author hanya boleh mengelola artikelnya sendiri
    private function authorizeOwner(Post $post): void
    {
        $u = auth()->user();
        abort_unless($u->isAdmin() || $post->user_id === $u->id, 403);
    }

    public function index()
    {
        $posts = Post::mine(auth()->user())->with(['user', 'category'])->latest()->paginate(10);

        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create', ['categories' => Category::orderBy('nama_kategori')->get()]);
    }

    public function store(Request $r)
    {
        $data = $r->validate($this->rules());
        $data['user_id'] = $r->user()->id;
        Post::create($data);

        return redirect()->route('posts.index')->with('success', 'Artikel berhasil dibuat.');
    }

    public function edit(Post $post)
    {
        $this->authorizeOwner($post);

        return view('posts.edit', ['post' => $post, 'categories' => Category::orderBy('nama_kategori')->get()]);
    }

    public function update(Request $r, Post $post)
    {
        $this->authorizeOwner($post);
        $post->update($r->validate($this->rules()));

        return redirect()->route('posts.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Post $post)
    {
        $this->authorizeOwner($post);
        $post->delete(); // soft delete

        return back()->with('success', 'Artikel dipindahkan ke Trash.');
    }

    public function trash()
    {
        $posts = Post::onlyTrashed()->mine(auth()->user())->with(['user', 'category'])->latest('deleted_at')->paginate(10);

        return view('posts.trash', compact('posts'));
    }

    public function restore($id)
    {
        $post = Post::onlyTrashed()->findOrFail($id);
        $this->authorizeOwner($post);
        $post->restore();

        return back()->with('success', 'Artikel berhasil dipulihkan.');
    }

    public function forceDelete($id)
    {
        $post = Post::onlyTrashed()->findOrFail($id);
        $this->authorizeOwner($post);
        $post->forceDelete();

        return back()->with('success', 'Artikel dihapus permanen.');
    }

}