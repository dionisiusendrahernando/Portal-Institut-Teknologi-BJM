<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'page_type' => 'greeting',
                'title' => 'Bertumbuh bersama teknologi dan potensi Banua.',
                'content' => 'Institut Teknologi Banjarmasin berkomitmen menghadirkan pendidikan tinggi yang relevan, riset terapan, dan kolaborasi untuk menjawab kebutuhan masyarakat. Kami percaya inovasi terbaik tumbuh dari pemahaman yang kuat terhadap lingkungan dan budaya lokal.',
            ],
            [
                'page_type' => 'vision_mission',
                'title' => 'Visi dan Misi',
                'content' => "VISI\nMenjadi institut teknologi unggul yang berkontribusi bagi pembangunan berkelanjutan di Kalimantan.\n\nMISI\n1. Menyelenggarakan pendidikan tinggi teknologi yang bermutu dan adaptif.\n2. Mengembangkan penelitian yang relevan dengan potensi lahan basah dan wilayah pesisir.\n3. Melaksanakan pengabdian melalui pemanfaatan ilmu pengetahuan dan teknologi.\n4. Membangun tata kelola transparan dan kemitraan yang saling menguatkan.",
            ],
        ];

        foreach ($pages as $page) {
            Page::query()->updateOrCreate(
                ['page_type' => $page['page_type']],
                [...$page, 'status' => 'published'],
            );
        }
    }
}
