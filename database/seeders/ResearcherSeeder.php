<?php

namespace Database\Seeders;

use App\Models\Researcher;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class ResearcherSeeder extends Seeder
{
    public function run(): void
    {
        $researchers = [
            ['slug' => 'aulia-rahman', 'name' => 'Dr. Aulia Rahman, M.Kom.', 'program' => 'teknik-informatika', 'position' => 'Lektor Kepala', 'nidn' => '9999000001', 'email' => 'aulia.rahman@example.test', 'bio' => 'Meneliti kecerdasan buatan dan analisis data untuk pemantauan lingkungan.', 'expertise' => ['Kecerdasan buatan', 'Pembelajaran mesin'], 'education' => ['S3 Ilmu Komputer', 'S2 Teknik Informatika']],
            ['slug' => 'bagus-prasetyo', 'name' => 'Ir. Bagus Prasetyo, M.T.', 'program' => 'teknik-sipil', 'position' => 'Lektor', 'nidn' => '9999000002', 'email' => 'bagus.prasetyo@example.test', 'bio' => 'Mengembangkan material dan infrastruktur yang sesuai dengan karakteristik tanah rawa.', 'expertise' => ['Infrastruktur rawa', 'Material konstruksi'], 'education' => ['S2 Teknik Sipil', 'S1 Teknik Sipil']],
            ['slug' => 'nabila-putri', 'name' => 'Dr. Nabila Putri, M.Eng.', 'program' => 'teknik-elektro', 'position' => 'Lektor', 'nidn' => '9999000003', 'email' => 'nabila.putri@example.test', 'bio' => 'Berfokus pada sistem kendali, instrumentasi, dan pemanfaatan energi terbarukan.', 'expertise' => ['Sistem kendali', 'Energi terbarukan'], 'education' => ['S3 Teknik Elektro', 'S2 Teknik Elektro']],
            ['slug' => 'rafi-akbar', 'name' => 'Rafi Akbar, M.Kom.', 'program' => 'sistem-informasi', 'position' => 'Asisten Ahli', 'nidn' => '9999000004', 'email' => 'rafi.akbar@example.test', 'bio' => 'Mengkaji tata kelola sistem informasi dan pemanfaatan data untuk layanan publik.', 'expertise' => ['Sistem informasi', 'Tata kelola data'], 'education' => ['S2 Sistem Informasi', 'S1 Sistem Informasi']],
            ['slug' => 'maya-lestari', 'name' => 'Dr. Maya Lestari, M.T.', 'program' => 'teknik-lingkungan', 'position' => 'Lektor Kepala', 'nidn' => '9999000005', 'email' => 'maya.lestari@example.test', 'bio' => 'Meneliti kualitas air, pengelolaan lahan basah, dan teknologi lingkungan.', 'expertise' => ['Kualitas air', 'Lahan basah'], 'education' => ['S3 Teknik Lingkungan', 'S2 Ilmu Lingkungan']],
            ['slug' => 'dimas-arya', 'name' => 'Dimas Arya, M.Ars.', 'program' => 'teknik-sipil', 'position' => 'Asisten Ahli', 'nidn' => '9999000006', 'email' => 'dimas.arya@example.test', 'bio' => 'Mengkaji rancangan kawasan dan bangunan yang responsif terhadap iklim tropis.', 'expertise' => ['Perancangan kawasan', 'Arsitektur tropis'], 'education' => ['S2 Arsitektur', 'S1 Arsitektur']],
        ];

        foreach ($researchers as $data) {
            $program = StudyProgram::query()->where('slug', $data['program'])->firstOrFail();
            unset($data['program']);

            Researcher::query()->updateOrCreate(
                ['slug' => $data['slug']],
                [...$data, 'study_program_id' => $program->id, 'academic_title' => null, 'photo_path' => null, 'is_active' => true],
            );
        }
    }
}
