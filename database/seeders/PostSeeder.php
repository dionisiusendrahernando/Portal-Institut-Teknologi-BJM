<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            ['slug' => 'wahana-pemantau-kualitas-air-sungai-barito', 'post_type' => 'news', 'title' => 'Tim Robotika ITBanjarmasin Luncurkan Wahana Pemantau Kualitas Air Sungai Barito', 'category' => 'Riset & Inovasi', 'excerpt' => 'Purwarupa berbasis sensor IoT ini memetakan tingkat kekeruhan dan pH perairan pasang surut.', 'body' => 'Dosen dan mahasiswa mengembangkan wahana pemantau berbasis sensor untuk mendukung penelitian kualitas air sungai. Kegiatan ini menjadi bagian dari kolaborasi pendidikan dan riset terapan kampus.'],
            ['slug' => 'simposium-rekayasa-lahan-basah-2026', 'post_type' => 'news', 'title' => 'Simposium Nasional Rekayasa Lahan Basah 2026 Dihadiri Peneliti', 'category' => 'Akademik', 'excerpt' => 'Forum akademik membahas ketahanan infrastruktur Kalimantan dalam menghadapi perubahan iklim.', 'body' => 'Simposium mempertemukan akademisi dan praktisi untuk bertukar pengetahuan tentang rekayasa lahan basah. Diskusi berfokus pada kebutuhan infrastruktur dan pembangunan berkelanjutan.'],
            ['slug' => 'laboratorium-komputasi-cerdas', 'post_type' => 'news', 'title' => 'Laboratorium Komputasi Cerdas Dukung Riset Kecerdasan Buatan', 'category' => 'Fasilitas', 'excerpt' => 'Fasilitas baru mendukung riset pembelajaran mesin dan pengolahan data lingkungan.', 'body' => 'Laboratorium Komputasi Cerdas digunakan untuk kegiatan pembelajaran dan riset sivitas akademika. Fasilitas ini mendukung pengembangan teknologi yang menjawab persoalan masyarakat.'],
            ['slug' => 'jadwal-krs-semester-genap', 'post_type' => 'announcement', 'title' => 'Jadwal Pengisian KRS Semester Genap', 'category' => 'Akademik', 'excerpt' => 'Mahasiswa dapat mengikuti informasi jadwal pengisian KRS melalui layanan akademik kampus.', 'body' => 'Informasi jadwal dan ketentuan pengisian Kartu Rencana Studi disampaikan melalui kanal resmi institut. Mahasiswa diminta memperhatikan pengumuman dari unit akademik.'],
            ['slug' => 'hibah-riset-internal', 'post_type' => 'announcement', 'title' => 'Penerimaan Proposal Hibah Riset Internal', 'category' => 'Penelitian', 'excerpt' => 'Dosen dapat mengajukan proposal penelitian melalui Lembaga Penelitian dan Pengabdian.', 'body' => 'Panduan dan jadwal penerimaan proposal hibah riset internal tersedia melalui Lembaga Penelitian dan Pengabdian.'],
        ];

        foreach ($posts as $index => $post) {
            Post::query()->updateOrCreate(
                ['slug' => $post['slug']],
                [...$post, 'status' => 'published', 'published_at' => now()->subDays($index + 1)],
            );
        }
    }
}
