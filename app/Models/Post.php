<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes;

    protected $fillable = ['judul', 'konten', 'status', 'category_id', 'user_id'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'publish');
    }

    // Admin melihat semua, author hanya miliknya sendiri
    public function scopeMine($query, User $user)
    {
        return $user->isAdmin() ? $query : $query->where('user_id', $user->id);
    }

}
