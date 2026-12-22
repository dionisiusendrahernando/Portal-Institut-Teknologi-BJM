<?php

namespace Database\Seeders;

use App\Models\Publication;
use App\Models\Researcher;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class PublicationSeeder extends Seeder
{
    public function run(): void
    {
        $publications = [
            ['slug' => 'prediksi-genangan-banjarmasin', 'title' => 'Prediksi Genangan Perkotaan Menggunakan Pembelajaran Mesin dan Data Sensor', 'type' => 'Jurnal Internasional', 'year' => 2026, 'program' => 'teknik-informatika', 'authors' => ['aulia-rahman', 'rafi-akbar'], 'abstract' => 'Penelitian ini menggabungkan data sensor lingkungan dan pembelajaran mesin untuk memperkirakan genangan di kawasan perkotaan.', 'publisher' => 'Journal of Tropical Computing', 'doi' => '10.1234/portal.2026.001', 'published_at' => '2026-02-14', 'keywords' => ['genangan', 'pembelajaran mesin', 'sensor'], 'status' => 'published', 'citation_count' => 8],
            ['slug' => 'kualitas-air-lahan-basah', 'title' => 'Pemantauan Kualitas Air Lahan Basah Berbasis Sensor Terdistribusi', 'type' => 'Jurnal Internasional', 'year' => 2026, 'program' => 'teknik-lingkungan', 'authors' => ['maya-lestari', 'aulia-rahman'], 'abstract' => 'Studi ini mengevaluasi rancangan pemantauan kualitas air dengan sensor berbiaya rendah pada kawasan lahan basah tropis.', 'publisher' => 'Environmental Systems Review', 'doi' => '10.1234/portal.2026.002', 'published_at' => '2026-03-08', 'keywords' => ['kualitas air', 'lahan basah', 'sensor'], 'status' => 'published', 'citation_count' => 5],
            ['slug' => 'material-beton-tanah-rawa', 'title' => 'Evaluasi Material Beton untuk Infrastruktur di Atas Tanah Rawa', 'type' => 'Jurnal Nasional', 'year' => 2025, 'program' => 'teknik-sipil', 'authors' => ['bagus-prasetyo', 'maya-lestari'], 'abstract' => 'Penelitian laboratorium membandingkan ketahanan campuran beton yang dirancang untuk kondisi tanah rawa.', 'publisher' => 'Jurnal Rekayasa Infrastruktur', 'doi' => '10.1234/portal.2025.003', 'published_at' => '2025-11-21', 'keywords' => ['beton', 'tanah rawa', 'infrastruktur'], 'status' => 'published', 'citation_count' => 12],
            ['slug' => 'kendali-mikrogrid-kampus', 'title' => 'Sistem Kendali Mikrogrid untuk Efisiensi Energi Fasilitas Kampus', 'type' => 'Prosiding', 'year' => 2026, 'program' => 'teknik-elektro', 'authors' => ['nabila-putri', 'dimas-arya'], 'abstract' => 'Makalah ini mengusulkan sistem kendali mikrogrid yang mengatur pemakaian energi berdasarkan kebutuhan gedung kampus.', 'publisher' => 'Seminar Nasional Teknologi Terapan', 'doi' => '10.1234/portal.2026.004', 'published_at' => '2026-04-19', 'keywords' => ['mikrogrid', 'energi', 'sistem kendali'], 'status' => 'published', 'citation_count' => 3],
            ['slug' => 'tata-kelola-data-riset', 'title' => 'Kerangka Tata Kelola Data untuk Kolaborasi Riset Perguruan Tinggi', 'type' => 'Jurnal Nasional', 'year' => 2025, 'program' => 'sistem-informasi', 'authors' => ['rafi-akbar', 'aulia-rahman'], 'abstract' => 'Kajian ini merumuskan praktik tata kelola data yang mendukung kolaborasi riset sekaligus menjaga kualitas informasi.', 'publisher' => 'Jurnal Sistem Informasi Nusantara', 'doi' => '10.1234/portal.2025.005', 'published_at' => '2025-09-10', 'keywords' => ['tata kelola data', 'kolaborasi', 'sistem informasi'], 'status' => 'published', 'citation_count' => 7],
            ['slug' => 'pemetaan-risiko-banjir-kawasan', 'title' => 'Pemetaan Risiko Banjir untuk Perencanaan Kawasan Perkotaan Tropis', 'type' => 'Prosiding', 'year' => 2024, 'program' => 'teknik-sipil', 'authors' => ['dimas-arya', 'bagus-prasetyo'], 'abstract' => 'Penelitian memadukan karakteristik kawasan dan data hidrologi untuk mendukung perencanaan ruang yang tangguh.', 'publisher' => 'Konferensi Infrastruktur Berkelanjutan', 'doi' => '10.1234/portal.2024.006', 'published_at' => '2024-08-05', 'keywords' => ['banjir', 'tata ruang', 'hidrologi'], 'status' => 'published', 'citation_count' => 16],
            ['slug' => 'pengolahan-limbah-organik-pasar', 'title' => 'Rancang Bangun Pengolahan Limbah Organik Pasar dengan Proses Terpadu', 'type' => 'Jurnal Nasional', 'year' => 2026, 'program' => 'teknik-lingkungan', 'authors' => ['maya-lestari', 'bagus-prasetyo', 'aulia-rahman'], 'abstract' => 'Studi terapan ini menguji proses pengolahan limbah organik yang sesuai untuk lingkungan pasar tradisional.', 'publisher' => 'Jurnal Teknologi Lingkungan Tropis', 'doi' => '10.1234/portal.2026.007', 'published_at' => '2026-05-22', 'keywords' => ['limbah organik', 'pengolahan', 'lingkungan'], 'status' => 'published', 'citation_count' => 2],
            ['slug' => 'keamanan-informasi-layanan-akademik', 'title' => 'Evaluasi Keamanan Informasi pada Layanan Akademik Berbasis Web', 'type' => 'Jurnal Nasional', 'year' => 2025, 'program' => 'sistem-informasi', 'authors' => ['rafi-akbar', 'nabila-putri'], 'abstract' => 'Penelitian memetakan risiko keamanan informasi pada layanan akademik dan menyusun rekomendasi penguatan tata kelola.', 'publisher' => 'Jurnal Informatika dan Masyarakat', 'doi' => '10.1234/portal.2025.008', 'published_at' => '2025-07-17', 'keywords' => ['keamanan informasi', 'layanan akademik', 'web'], 'status' => 'published', 'citation_count' => 9],
            ['slug' => 'energi-surya-bangunan-pendidikan', 'title' => 'Analisis Potensi Energi Surya pada Bangunan Pendidikan di Kalimantan', 'type' => 'Jurnal Internasional', 'year' => 2024, 'program' => 'teknik-elektro', 'authors' => ['nabila-putri'], 'abstract' => 'Analisis potensi surya dilakukan untuk mengidentifikasi peluang penerapan energi terbarukan di lingkungan pendidikan.', 'publisher' => 'Renewable Energy Applications', 'doi' => '10.1234/portal.2024.009', 'published_at' => '2024-06-11', 'keywords' => ['energi surya', 'bangunan', 'Kalimantan'], 'status' => 'published', 'citation_count' => 21],
            ['slug' => 'arsitektur-responsif-iklim-tropis', 'title' => 'Prinsip Rancangan Ruang Publik yang Responsif terhadap Iklim Tropis', 'type' => 'Prosiding', 'year' => 2025, 'program' => 'teknik-sipil', 'authors' => ['dimas-arya', 'nabila-putri'], 'abstract' => 'Makalah ini membahas strategi rancangan ruang publik yang meningkatkan kenyamanan dan efisiensi energi.', 'publisher' => 'Forum Rancang Bangun Nusantara', 'doi' => '10.1234/portal.2025.010', 'published_at' => '2025-05-03', 'keywords' => ['arsitektur tropis', 'ruang publik', 'efisiensi energi'], 'status' => 'published', 'citation_count' => 4],
            ['slug' => 'dashboard-kualitas-lingkungan', 'title' => 'Pengembangan Dasbor Informasi Kualitas Lingkungan untuk Masyarakat', 'type' => 'Jurnal Nasional', 'year' => 2026, 'program' => 'sistem-informasi', 'authors' => ['rafi-akbar', 'maya-lestari'], 'abstract' => 'Dasbor menyajikan data lingkungan dalam bentuk yang mudah dipahami untuk mendukung literasi dan pengambilan keputusan.', 'publisher' => 'Jurnal Data dan Kebijakan Publik', 'doi' => '10.1234/portal.2026.011', 'published_at' => '2026-06-01', 'keywords' => ['dasbor', 'kualitas lingkungan', 'informasi publik'], 'status' => 'published', 'citation_count' => 1],
            ['slug' => 'model-drainase-kawasan-kampus', 'title' => 'Model Drainase Berkelanjutan untuk Pengembangan Kawasan Kampus', 'type' => 'Prosiding', 'year' => 2026, 'program' => 'teknik-sipil', 'authors' => ['bagus-prasetyo', 'dimas-arya'], 'abstract' => 'Rancangan konseptual ini mengevaluasi pendekatan drainase berkelanjutan untuk mengurangi limpasan air hujan di kawasan kampus.', 'publisher' => 'Seminar Rekayasa dan Lingkungan', 'doi' => '10.1234/portal.2026.012', 'published_at' => null, 'keywords' => ['drainase', 'kampus', 'keberlanjutan'], 'status' => 'draft', 'citation_count' => 0],
        ];

        foreach ($publications as $data) {
            $studyProgram = StudyProgram::query()->where('slug', $data['program'])->firstOrFail();
            $researcherSlugs = $data['authors'];
            unset($data['program'], $data['authors']);

            $publication = Publication::query()->updateOrCreate(
                ['slug' => $data['slug']],
                [...$data, 'study_program_id' => $studyProgram->id],
            );

            $authors = [];

            foreach ($researcherSlugs as $index => $researcherSlug) {
                $researcher = Researcher::query()->where('slug', $researcherSlug)->firstOrFail();
                $authors[$researcher->id] = ['author_order' => $index + 1];
            }

            $publication->researchers()->sync($authors);
        }
    }
}
