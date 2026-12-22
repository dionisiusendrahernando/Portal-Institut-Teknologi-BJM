<?php

namespace Tests\Feature;

use App\Models\StudyProgram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicRoutesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'portal.admin.email' => 'admin@example.test',
            'portal.admin.password' => 'test-only-password',
        ]);

        $this->seed();
    }

    public function test_public_pages_and_database_sample_details_are_available(): void
    {
        $paths = [
            '/',
            '/visi-misi',
            '/program-studi',
            '/fasilitas',
            '/berita',
            '/berita/wahana-pemantau-kualitas-air-sungai-barito',
            '/publikasi',
            '/publikasi/prediksi-genangan-banjarmasin',
            '/dosen',
            '/dosen/aulia-rahman',
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_news_and_publications_can_be_searched_and_filtered(): void
    {
        $programId = StudyProgram::query()->where('slug', 'teknik-informatika')->value('id');

        $this->get('/berita?q=robotika')
            ->assertOk()
            ->assertSee('Tim Robotika ITBanjarmasin');

        $this->get('/publikasi?q=aulia&type=Jurnal+Internasional&year=2026&program='.$programId)
            ->assertOk()
            ->assertSee('Prediksi Genangan Perkotaan');
    }
}
