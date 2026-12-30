<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;


class HomeController extends Controller
{
    public function index(Request $r)
    {
        $posts = Post::published()->with(['user', 'category'])
            ->when($r->category, fn ($q, $v) => $q->where('category_id', $v))
            ->when($r->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('judul', 'like', "%$v%")->orWhere('konten', 'like', "%$v%")))
            ->latest()->paginate(6)->withQueryString();

        $headline = Post::published()->with(['user', 'category'])->latest()->first();
        $categories = Category::withCount(['posts' => fn ($q) => $q->where('status', 'publish')])->get();

        return view('home', compact('posts', 'headline', 'categories'));
    }

    public function show(Post $post)
    {
        abort_unless($post->status === 'publish', 404);
        $post->load(['user', 'category']);

        return view('show', compact('post'));
    }
}
