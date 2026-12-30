<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $admin = User::updateOrCreate(['email' => 'admin@battle.com'],
            ['name' => 'Admin Akademik', 'password' => 'password', 'role' => 'admin']);
        $budi = User::updateOrCreate(['email' => 'budi@battle.com'],
            ['name' => 'Budi Penulis', 'password' => 'password', 'role' => 'author']);
        $siti = User::updateOrCreate(['email' => 'siti@battle.com'],
            ['name' => 'Siti Penulis', 'password' => 'password', 'role' => 'author']);

        $cats = [];
        foreach (['Akademik', 'Kegiatan Mahasiswa', 'Pengumuman Resmi'] as $n) {
            $cats[] = Category::updateOrCreate(['slug' => Str::slug($n)], ['nama_kategori' => $n]);
        }

        $judul = [
            'Pengumuman Seleksi Beasiswa Unggulan 2026/2027', 'Workshop Pemrograman Laravel 11',
            'Prestasi Tim Robotik di Tingkat Nasional', 'Kalender Akademik Semester Genap',
            'Panduan KRS Online Mahasiswa Baru', 'Lomba Karya Tulis Ilmiah Kampus',
            'Jadwal Ujian Akhir Semester Ganjil', 'Rencana Pembangunan Gedung Perpustakaan',
        ];
        foreach ($judul as $n => $j) {
            Post::create([
                'user_id' => [$admin->id, $budi->id, $siti->id][$n % 3],
                'category_id' => $cats[$n % 3]->id,
                'judul' => $j,
                'konten' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. ' . str_repeat('Sed do eiusmod tempor incididunt ut labore. ', 8),
                'status' => $n % 4 === 3 ? 'draft' : 'publish',
            ]);
        }

    }

}
