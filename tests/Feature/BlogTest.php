<?php

namespace Tests\Feature;

use App\Models\{Category, Post, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    public function test_alur_utama(): void
    {
        $this->seed();
        $admin = User::where('role', 'admin')->first();
        $budi = User::where('email', 'budi@battle.com')->first();
        $this->get('/')->assertOk();
        $this->get('/artikel/' . Post::published()->first()->id)->assertOk();

        foreach (['/dashboard', '/posts', '/posts/create', '/posts/trash', '/categories', '/categories/create', '/users', '/profile', '/categories/1/edit'] as $u) {
            $this->actingAs($admin)->get($u)->assertOk();
        }
        foreach (['/categories', '/users'] as $u) {
            $this->actingAs($budi)->get($u)->assertForbidden();
        }
        $this->actingAs($budi)->post('/categories', ['nama_kategori' => 'X'])->assertForbidden();

        $data = ['judul' => 'Artikel percobaan baru', 'konten' => 'Isi', 'status' => 'publish', 'category_id' => 1];
        $this->post('/posts', $data)->assertRedirect('/posts');
        $post = Post::where('judul', $data['judul'])->firstOrFail();
        $this->get("/posts/{$post->id}/edit")->assertOk();
        $this->put("/posts/{$post->id}", ['status' => 'draft'] + $data)->assertRedirect('/posts');
        $this->delete("/posts/{$post->id}");
        $this->patch("/posts/{$post->id}/restore");
        $this->assertNotSoftDeleted($post);
        $other = Post::where('user_id', $admin->id)->first();
        $this->get("/posts/{$other->id}/edit")->assertForbidden();

        $this->actingAs($admin)->post('/categories', ['nama_kategori' => 'Baru'])->assertRedirect('/categories');
        $this->assertDatabaseHas('categories', ['slug' => 'baru']);
        $this->delete('/categories/1')->assertSessionHas('error');
        $this->patch("/users/{$budi->id}/toggle");
        $this->actingAs($budi->fresh())->get('/posts')->assertRedirect('/login');
    }
}
