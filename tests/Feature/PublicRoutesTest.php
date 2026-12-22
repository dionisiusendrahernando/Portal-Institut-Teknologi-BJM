<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicRoutesTest extends TestCase
{
    public function test_public_pages_and_sample_details_are_available(): void
    {
        $paths = [
            '/',
            '/visi-misi',
            '/program-studi',
            '/fasilitas',
            '/berita',
            '/berita/wahana-pemantau-kualitas-air-sungai-barito',
            '/publikasi',
            '/publikasi/pemodelan-hidrologi-adaptif',
            '/dosen',
            '/dosen/rina-marlina',
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_news_and_publications_can_be_searched_and_filtered(): void
    {
        $this->get('/berita?q=robotika')
            ->assertOk()
            ->assertSee('Tim Robotika ITBanjarmasin');

        $this->get('/publikasi?q=hidrologi&type=Jurnal+Internasional&year=2026&program=Teknik+Informatika')
            ->assertOk()
            ->assertSee('Pemodelan Hidrologi Adaptif');
    }
}
