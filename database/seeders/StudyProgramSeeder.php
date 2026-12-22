<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            ['name' => 'Teknik Informatika', 'slug' => 'teknik-informatika', 'description' => 'Komputasi, kecerdasan buatan, rekayasa perangkat lunak, dan pengolahan data.'],
            ['name' => 'Teknik Sipil', 'slug' => 'teknik-sipil', 'description' => 'Perencanaan infrastruktur yang adaptif terhadap kawasan rawa dan pesisir.'],
            ['name' => 'Teknik Elektro', 'slug' => 'teknik-elektro', 'description' => 'Elektronika, sistem kendali, telekomunikasi, dan energi terbarukan.'],
            ['name' => 'Sistem Informasi', 'slug' => 'sistem-informasi', 'description' => 'Penerapan teknologi informasi untuk kebutuhan organisasi dan masyarakat.'],
            ['name' => 'Teknik Lingkungan', 'slug' => 'teknik-lingkungan', 'description' => 'Pengelolaan lingkungan dan teknologi untuk pembangunan berkelanjutan.'],
        ];

        foreach ($programs as $program) {
            StudyProgram::query()->updateOrCreate(
                ['slug' => $program['slug']],
                [...$program, 'degree' => 'Sarjana (S1)', 'accreditation' => 'Data contoh', 'is_active' => true],
            );
        }
    }
}
