<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicPageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'slides' => $this->slides(),
            'news' => array_slice($this->news(), 0, 3),
            'announcements' => array_slice($this->announcements(), 0, 3),
            'publications' => array_slice($this->publications(), 0, 3),
            'programs' => array_slice($this->programsData(), 0, 3),
        ]);
    }

    public function visionMission()
    {
        return view('pages.vision-mission');
    }

    public function programs()
    {
        return view('pages.programs', ['programs' => $this->programsData()]);
    }

    public function facilities()
    {
        return view('pages.facilities', ['facilities' => $this->facilitiesData()]);
    }

    public function newsIndex(Request $request)
    {
        $term = trim((string) $request->query('q', ''));
        $news = collect($this->news())
            ->when($term !== '', fn ($items) => $items->filter(fn ($item) => Str::contains(Str::lower($item['title'].' '.$item['excerpt'].' '.$item['category']), Str::lower($term))))
            ->values();

        return view('pages.news.index', ['news' => $news, 'term' => $term]);
    }

    public function newsShow(string $slug)
    {
        $news = collect($this->news())->firstWhere('slug', $slug);
        abort_unless($news, 404);

        return view('pages.news.show', [
            'article' => $news,
            'related' => collect($this->news())->where('slug', '!=', $slug)->take(2),
        ]);
    }

    public function publicationsIndex(Request $request)
    {
        $term = trim((string) $request->query('q', ''));
        $type = (string) $request->query('type', '');
        $year = (string) $request->query('year', '');
        $program = (string) $request->query('program', '');
        $publications = collect($this->publications())->filter(function (array $item) use ($term, $type, $year, $program) {
            $matchesTerm = $term === '' || Str::contains(Str::lower($item['title'].' '.$item['abstract'].' '.implode(' ', $item['authors'])), Str::lower($term));
            $matchesType = $type === '' || $item['type'] === $type;
            $matchesYear = $year === '' || (string) $item['year'] === $year;
            $matchesProgram = $program === '' || $item['program'] === $program;

            return $matchesTerm && $matchesType && $matchesYear && $matchesProgram;
        })->values();

        return view('pages.publications.index', [
            'publications' => $publications,
            'term' => $term,
            'selectedType' => $type,
            'selectedYear' => $year,
            'selectedProgram' => $program,
            'types' => collect($this->publications())->pluck('type')->unique()->values(),
            'years' => collect($this->publications())->pluck('year')->unique()->sortDesc()->values(),
            'programs' => collect($this->publications())->pluck('program')->unique()->values(),
        ]);
    }

    public function publicationShow(string $slug)
    {
        $publication = collect($this->publications())->firstWhere('slug', $slug);
        abort_unless($publication, 404);

        return view('pages.publications.show', ['publication' => $publication]);
    }

    public function lecturersIndex()
    {
        return view('pages.lecturers.index', ['lecturers' => $this->lecturers()]);
    }

    public function lecturerShow(string $slug)
    {
        $lecturer = collect($this->lecturers())->firstWhere('slug', $slug);
        abort_unless($lecturer, 404);
        $publications = collect($this->publications())->filter(fn ($item) => in_array($slug, $item['researchers'], true))->values();

        return view('pages.lecturers.show', compact('lecturer', 'publications'));
    }

    private function slides(): array
    {
        return [
            ['eyebrow' => 'Institut Teknologi Banjarmasin', 'title' => 'Teknologi untuk masa depan Kalimantan yang berkelanjutan.', 'description' => 'Pendidikan, riset, dan inovasi yang tumbuh bersama potensi lahan basah dan masyarakat Banua.', 'image' => 'images/campus.png', 'alt' => 'Kawasan kampus Institut Teknologi Banjarmasin'],
            ['eyebrow' => 'Riset dan Inovasi', 'title' => 'Gagasan lokal, dampak untuk Indonesia.', 'description' => 'Kolaborasi sivitas akademika menghasilkan solusi teknologi untuk tantangan nyata di sekitar kita.', 'image' => 'images/news-river.png', 'alt' => 'Riset pemantauan kualitas air sungai'],
            ['eyebrow' => 'Belajar dan Berkarya', 'title' => 'Ruang tumbuh bagi generasi insinyur masa depan.', 'description' => 'Jelajahi program studi, fasilitas pembelajaran, dan kehidupan akademik kami.', 'image' => 'images/facility-lab.png', 'alt' => 'Fasilitas laboratorium kampus'],
        ];
    }

    private function news(): array
    {
        return [
            ['slug' => 'wahana-pemantau-kualitas-air-sungai-barito', 'title' => 'Tim Robotika ITBanjarmasin Luncurkan Wahana Pemantau Kualitas Air Sungai Barito', 'category' => 'Riset & Inovasi', 'date' => '19 Desember 2026', 'excerpt' => 'Purwarupa berbasis sensor IoT ini memetakan tingkat kekeruhan dan pH perairan pasang surut secara waktu nyata.', 'image' => 'images/news-river.png', 'alt' => 'Tim peneliti mengembangkan alat pemantau kualitas air'],
            ['slug' => 'simposium-rekayasa-lahan-basah-2026', 'title' => 'Simposium Nasional Rekayasa Lahan Basah 2026 Dihadiri 400 Peneliti', 'category' => 'Akademik', 'date' => '15 Desember 2026', 'excerpt' => 'Forum tahunan membahas ketahanan infrastruktur Kalimantan dalam menghadapi perubahan iklim.', 'image' => 'images/news-symposium.png', 'alt' => 'Simposium akademik di lingkungan kampus'],
            ['slug' => 'laboratorium-komputasi-cerdas', 'title' => 'Laboratorium Komputasi Cerdas Dukung Riset Kecerdasan Buatan', 'category' => 'Fasilitas', 'date' => '11 Desember 2026', 'excerpt' => 'Fasilitas baru mendukung riset pembelajaran mesin dan pemrosesan data lingkungan.', 'image' => 'images/facility-lab.png', 'alt' => 'Laboratorium komputasi dan riset'],
            ['slug' => 'mahasiswa-juara-kompetisi-jembatan', 'title' => 'Mahasiswa Teknik Sipil Raih Juara Kompetisi Jembatan Nasional', 'category' => 'Kemahasiswaan', 'date' => '6 Desember 2026', 'excerpt' => 'Rancangan jembatan tahan korosi karya mahasiswa Banua berhasil meraih penghargaan nasional.', 'image' => 'images/news-symposium.png', 'alt' => 'Mahasiswa mengikuti kegiatan akademik'],
        ];
    }

    private function announcements(): array
    {
        return [
            ['title' => 'Jadwal Pengisian KRS Semester Genap 2026/2027', 'date' => '20 Desember 2026', 'unit' => 'Biro Akademik dan Kemahasiswaan'],
            ['title' => 'Penerimaan Proposal Hibah Riset Internal', 'date' => '17 Desember 2026', 'unit' => 'Lembaga Penelitian dan Pengabdian'],
            ['title' => 'Pembukaan Beasiswa Prestasi Sains dan Teknik', 'date' => '12 Desember 2026', 'unit' => 'Direktorat Kemahasiswaan'],
        ];
    }

    private function publications(): array
    {
        return [
            ['slug' => 'pemodelan-hidrologi-adaptif', 'title' => 'Pemodelan Hidrologi Adaptif Berbasis Pembelajaran Mesin untuk Drainase Kota Banjarmasin', 'type' => 'Jurnal Internasional', 'year' => 2026, 'program' => 'Teknik Informatika', 'authors' => ['Dr. Rina Marlina, M.Kom.', 'Ir. Budi Santoso, M.T.'], 'researchers' => ['rina-marlina', 'budi-santoso'], 'abstract' => 'Penelitian ini mengembangkan model prediksi tinggi muka air yang menggabungkan data curah hujan, debit sungai, serta sensor IoT di kanal utama Banjarmasin. Model membantu mendukung perencanaan drainase dan peringatan dini genangan.', 'publisher' => 'IEEE Access', 'doi' => '10.1109/ITB.2026.014', 'date' => '14 November 2026', 'keywords' => ['Hidrologi lahan basah', 'Pembelajaran mesin', 'Drainase perkotaan', 'Sensor IoT']],
            ['slug' => 'deteksi-dini-kebakaran-gambut', 'title' => 'Deteksi Dini Kebakaran Lahan Gambut melalui Citra Satelit dan Jaringan Saraf', 'type' => 'Jurnal Nasional', 'year' => 2025, 'program' => 'Teknik Informatika', 'authors' => ['Dr. Rina Marlina, M.Kom.'], 'researchers' => ['rina-marlina'], 'abstract' => 'Studi ini mengevaluasi pemanfaatan citra satelit dan pembelajaran mendalam untuk mengenali indikasi awal kebakaran pada lahan gambut tropis.', 'publisher' => 'Jurnal Teknologi Informasi dan Ilmu Komputer', 'doi' => '10.14710/JTI.2025.112', 'date' => '22 Agustus 2025', 'keywords' => ['Citra satelit', 'Lahan gambut', 'Kecerdasan buatan']],
            ['slug' => 'material-beton-ramah-lingkungan', 'title' => 'Material Beton Ramah Lingkungan untuk Infrastruktur Kawasan Rawa', 'type' => 'Prosiding', 'year' => 2026, 'program' => 'Teknik Sipil', 'authors' => ['Ir. Budi Santoso, M.T.', 'Dr. Siti Rahmah, S.T., M.Eng.'], 'researchers' => ['budi-santoso', 'siti-rahmah'], 'abstract' => 'Eksperimen material ini menguji campuran beton dengan bahan lokal untuk meningkatkan ketahanan struktur pada kondisi tanah rawa.', 'publisher' => 'Seminar Nasional Rekayasa Infrastruktur', 'doi' => '10.1234/SNRI.2026.087', 'date' => '3 Oktober 2026', 'keywords' => ['Beton', 'Infrastruktur', 'Lahan rawa']],
        ];
    }

    private function programsData(): array
    {
        return [
            ['name' => 'Teknik Informatika', 'degree' => 'Sarjana (S1)', 'description' => 'Mempelajari komputasi, kecerdasan buatan, rekayasa perangkat lunak, dan pengolahan data.', 'icon' => '01'],
            ['name' => 'Teknik Sipil', 'degree' => 'Sarjana (S1)', 'description' => 'Merancang infrastruktur tangguh yang menjawab karakteristik wilayah rawa dan pesisir.', 'icon' => '02'],
            ['name' => 'Teknik Elektro', 'degree' => 'Sarjana (S1)', 'description' => 'Mengembangkan sistem elektronika, telekomunikasi, kendali, dan energi terbarukan.', 'icon' => '03'],
            ['name' => 'Sistem Informasi', 'degree' => 'Sarjana (S1)', 'description' => 'Menghubungkan teknologi informasi dengan kebutuhan organisasi dan masyarakat.', 'icon' => '04'],
        ];
    }

    private function facilitiesData(): array
    {
        return [
            ['name' => 'Laboratorium Komputasi Cerdas', 'description' => 'Ruang riset dengan komputasi berperforma tinggi untuk kecerdasan buatan, analisis data, dan simulasi.', 'image' => 'images/facility-lab.png', 'tag' => 'Riset dan komputasi'],
            ['name' => 'Laboratorium Rekayasa Lahan Basah', 'description' => 'Fasilitas pengujian material dan model lingkungan untuk kebutuhan infrastruktur kawasan rawa.', 'image' => 'images/campus.png', 'tag' => 'Teknik dan lingkungan'],
            ['name' => 'Perpustakaan Digital', 'description' => 'Akses koleksi ilmiah, jurnal, ruang baca, dan layanan referensi untuk sivitas akademika.', 'image' => 'images/news-symposium.png', 'tag' => 'Sumber belajar'],
            ['name' => 'Studio Inovasi Mahasiswa', 'description' => 'Ruang kolaborasi untuk mengembangkan purwarupa, proyek rekayasa, dan karya lintas disiplin.', 'image' => 'images/news-river.png', 'tag' => 'Kolaborasi'],
        ];
    }

    private function lecturers(): array
    {
        return [
            ['slug' => 'rina-marlina', 'name' => 'Dr. Rina Marlina, S.Kom., M.Kom.', 'title' => 'Lektor Kepala', 'program' => 'Teknik Informatika', 'expertise' => ['Kecerdasan buatan', 'Pembelajaran mesin', 'Pemodelan hidrologi'], 'email' => 'rina.marlina@itbanjarmasin.ac.id', 'image' => 'images/lecturer-rina.png', 'bio' => 'Meneliti penerapan kecerdasan buatan dan sensor cerdas untuk mendukung ketahanan lingkungan lahan basah.', 'education' => ['S3 Ilmu Komputer — Institut Teknologi Bandung, 2018', 'S2 Teknik Informatika — Universitas Gadjah Mada, 2012', 'S1 Teknik Informatika — Institut Teknologi Sepuluh Nopember, 2008']],
            ['slug' => 'budi-santoso', 'name' => 'Ir. Budi Santoso, M.T.', 'title' => 'Lektor', 'program' => 'Teknik Sipil', 'expertise' => ['Infrastruktur rawa', 'Material konstruksi', 'Hidrologi perkotaan'], 'email' => 'budi.santoso@itbanjarmasin.ac.id', 'image' => 'images/campus.png', 'bio' => 'Fokus pada pengembangan infrastruktur yang adaptif terhadap karakteristik tanah dan air di Kalimantan.', 'education' => ['S2 Teknik Sipil — Institut Teknologi Bandung, 2014', 'S1 Teknik Sipil — Universitas Lambung Mangkurat, 2009']],
            ['slug' => 'siti-rahmah', 'name' => 'Dr. Siti Rahmah, S.T., M.Eng.', 'title' => 'Lektor', 'program' => 'Teknik Elektro', 'expertise' => ['Energi terbarukan', 'Sistem kendali', 'Elektronika daya'], 'email' => 'siti.rahmah@itbanjarmasin.ac.id', 'image' => 'images/facility-lab.png', 'bio' => 'Mengembangkan sistem energi dan kendali yang efisien untuk mendukung kebutuhan kawasan tropis.', 'education' => ['S3 Teknik Elektro — Universitas Gadjah Mada, 2021', 'S2 Teknik Elektro — Institut Teknologi Sepuluh Nopember, 2015']],
        ];
    }
}
