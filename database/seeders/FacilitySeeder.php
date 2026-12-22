<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            ['name' => 'Laboratorium Komputasi Cerdas', 'slug' => 'laboratorium-komputasi-cerdas', 'description' => 'Fasilitas komputasi untuk mendukung kecerdasan buatan, analisis data, dan simulasi.'],
            ['name' => 'Laboratorium Rekayasa Lahan Basah', 'slug' => 'laboratorium-rekayasa-lahan-basah', 'description' => 'Ruang pengujian material dan model lingkungan untuk infrastruktur kawasan rawa.'],
            ['name' => 'Perpustakaan Digital', 'slug' => 'perpustakaan-digital', 'description' => 'Layanan koleksi ilmiah, jurnal, ruang baca, dan referensi sivitas akademika.'],
            ['name' => 'Studio Inovasi Mahasiswa', 'slug' => 'studio-inovasi-mahasiswa', 'description' => 'Ruang kolaborasi untuk mengembangkan purwarupa dan proyek rekayasa mahasiswa.'],
        ];

        foreach ($facilities as $index => $facility) {
            Facility::query()->updateOrCreate(
                ['slug' => $facility['slug']],
                [...$facility, 'sort_order' => $index + 1, 'is_active' => true],
            );
        }
    }
}
