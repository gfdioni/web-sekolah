<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use TomatoPHP\FilamentCms\Models\Category;
use TomatoPHP\FilamentCms\Models\Post;

class SchoolContentSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        // Create categories for news
        $newsCategory = Category::create([
            'type' => 'category',
            'for' => 'posts',
            'name' => ['en' => 'Berita Sekolah'],
            'slug' => 'berita-sekolah',
            'description' => ['en' => 'Berita terbaru dari SMAK Santa Maria Malang'],
            'is_active' => true,
        ]);

        // Create categories for gallery
        $galleryCategory = Category::create([
            'type' => 'category',
            'for' => 'posts',
            'name' => ['en' => 'Galeri Foto'],
            'slug' => 'galeri-foto',
            'description' => ['en' => 'Galeri foto kegiatan SMAK Santa Maria Malang'],
            'is_active' => true,
        ]);

        // Create news posts
        $newsTitles = [
            'SMAK Santa Maria Raih Juara Lomba Sains Nasional',
            'Peringatan Hari Pendidikan Nasional 2026',
            'Kegiatan Study Tour Kelas XII',
            'Penerimaan Peserta Didik Baru Tahun Ajaran 2026/2027',
            'Pelatihan Guru Kurikulum Merdeka',
            'Festival Seni dan Budaya SMAK Santa Maria',
            'Kunjungan Kerja ke Universitas Brawijaya',
            'Peringatan Hari Sumpah Pemuda',
            'Prestasi Siswa di Olimpiade Matematika',
            'Kegiatan Retreat Kelas XI',
        ];

        foreach ($newsTitles as $index => $title) {
            Post::create([
                'type' => 'news',
                'title' => ['en' => $title],
                'slug' => Str::slug($title),
                'short_description' => ['en' => fake()->paragraph(1)],
                'body' => ['en' => fake()->paragraphs(3, true)],
                'is_published' => true,
                'published_at' => now()->subDays(10 - $index),
                'author_id' => $user?->id,
                'author_type' => $user ? get_class($user) : null,
            ])->categories()->attach($newsCategory);
        }

        // Create gallery posts
        $galleryTitles = [
            'Upacara Bendera Hari Senin',
            'Kegiatan Belajar Mengajar di Laboratorium',
            'Pertandingan Olahraga Antar Kelas',
            'Perayaan Natal di Sekolah',
            'Kegiatan Ekstrakurikuler Basket',
            'Foto Kelulusan Kelas XII',
            'Kegiatan Pramuka',
            'Perayaan Imlek di SMAK Santa Maria',
            'Workshop Seni Lukis',
            'Kegiatan Bakti Sosial',
        ];

        foreach ($galleryTitles as $index => $title) {
            Post::create([
                'type' => 'gallery',
                'title' => ['en' => $title],
                'slug' => Str::slug($title),
                'short_description' => ['en' => fake()->paragraph(1)],
                'body' => ['en' => fake()->paragraphs(2, true)],
                'is_published' => true,
                'published_at' => now()->subDays(10 - $index),
                'author_id' => $user?->id,
                'author_type' => $user ? get_class($user) : null,
            ])->categories()->attach($galleryCategory);
        }

        // Create page content for extracurricular
        Post::create([
            'type' => 'extracurricular',
            'title' => ['en' => 'Ekstrakurikuler'],
            'slug' => 'ekstrakurikuler',
            'short_description' => ['en' => 'Kegiatan ekstrakurikuler di SMAK Santa Maria Malang'],
            'body' => ['en' => '<h3>Kegiatan Ekstrakurikuler</h3><p>SMAK Santa Maria Malang menyediakan berbagai kegiatan ekstrakurikuler untuk mengembangkan bakat dan minat siswa:</p><ul><li>Basket</li><li>Futsal</li><li>Badminton</li><li>Pramuka</li><li>Paduan Suara</li><li>Seni Lukis</li><li>Tari Tradisional</li><li>English Club</li><li>Karya Ilmiah Remaja</li></ul>'],
            'is_published' => true,
            'published_at' => now(),
            'author_id' => $user?->id,
            'author_type' => $user ? get_class($user) : null,
        ]);

        // Create page content for boarding house
        Post::create([
            'type' => 'boarding',
            'title' => ['en' => 'Asrama'],
            'slug' => 'asrama',
            'short_description' => ['en' => 'Fasilitas asrama SMAK Santa Maria Malang'],
            'body' => ['en' => '<h3>Asrama SMAK Santa Maria Malang</h3><p>Asrama SMAK Santa Maria Malang menyediakan lingkungan belajar yang nyaman dan aman bagi siswa yang berasal dari luar kota. Fasilitas asrama meliputi:</p><ul><li>Kamar tidur ber-AC</li><li>Ruang belajar</li><li>Mushola</li><li>Lapangan olahraga</li><li>Kantin</li><li>Laundry</li></ul>'],
            'is_published' => true,
            'published_at' => now(),
            'author_id' => $user?->id,
            'author_type' => $user ? get_class($user) : null,
        ]);
    }
}
