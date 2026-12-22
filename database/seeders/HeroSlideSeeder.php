<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            ['title' => 'Teknologi untuk masa depan Kalimantan yang berkelanjutan.', 'subtitle' => 'Pendidikan, riset, dan inovasi yang tumbuh bersama potensi lahan basah dan masyarakat Banua.'],
            ['title' => 'Gagasan lokal, dampak untuk Indonesia.', 'subtitle' => 'Kolaborasi sivitas akademika menghasilkan solusi teknologi untuk tantangan nyata di sekitar kita.'],
            ['title' => 'Ruang tumbuh bagi generasi insinyur masa depan.', 'subtitle' => 'Jelajahi program studi, fasilitas pembelajaran, dan kehidupan akademik kami.'],
        ];

        foreach ($slides as $index => $slide) {
            HeroSlide::query()->updateOrCreate(
                ['title' => $slide['title']],
                [...$slide, 'sort_order' => $index + 1, 'is_active' => true],
            );
        }
    }
}
