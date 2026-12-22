<?php

namespace Tests\Feature;

use App\Models\Publication;
use App\Models\Researcher;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudAndPublicContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_resource_lists_and_create_forms_render_for_every_module(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $routes = [
            'admin.hero-slides.index', 'admin.hero-slides.create',
            'admin.pages.index', 'admin.pages.create',
            'admin.posts.index', 'admin.posts.create',
            'admin.study-programs.index', 'admin.study-programs.create',
            'admin.facilities.index', 'admin.facilities.create',
            'admin.site-links.index', 'admin.site-links.create',
            'admin.users.index', 'admin.users.create',
            'admin.researchers.index', 'admin.researchers.create',
            'admin.publications.index', 'admin.publications.create',
        ];

        $this->actingAs($admin);

        foreach ($routes as $route) {
            $this->get(route($route))->assertOk();
        }
    }

    public function test_admin_can_create_each_remaining_cms_module(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $program = StudyProgram::factory()->create();
        $this->actingAs($admin);

        $this->post(route('admin.study-programs.store'), [
            'name' => 'Program Studi Uji', 'degree' => 'Sarjana (S1)', 'description' => 'Deskripsi.', 'is_active' => 1,
        ])->assertRedirect(route('admin.study-programs.index'));

        $this->post(route('admin.facilities.store'), [
            'name' => 'Fasilitas Uji', 'description' => 'Deskripsi.', 'sort_order' => 1, 'is_active' => 1,
        ])->assertRedirect(route('admin.facilities.index'));

        $this->post(route('admin.hero-slides.store'), [
            'title' => 'Sorotan Uji', 'subtitle' => 'Deskripsi.', 'sort_order' => 1, 'is_active' => 1,
        ])->assertRedirect(route('admin.hero-slides.index'));

        $this->post(route('admin.pages.store'), [
            'page_type' => 'greeting', 'title' => 'Sambutan Uji', 'content' => 'Isi sambutan.', 'status' => 'published',
        ])->assertRedirect(route('admin.pages.index'));

        $this->post(route('admin.site-links.store'), [
            'label' => 'Sistem Akademik', 'url' => 'https://example.test/akademik', 'link_group' => 'footer', 'is_active' => 1,
        ])->assertRedirect(route('admin.site-links.index'));

        $this->post(route('admin.researchers.store'), [
            'study_program_id' => $program->id,
            'name' => 'Dosen Uji',
            'position' => 'Lektor',
            'email' => 'dosen-uji@example.test',
            'expertise' => 'Riset, Teknologi',
            'education' => 'S2 Teknik, S1 Teknik',
            'is_active' => 1,
        ])->assertRedirect(route('admin.researchers.index'));

        $this->post(route('admin.users.store'), [
            'name' => 'Editor Uji',
            'email' => 'editor-uji@example.test',
            'role' => User::ROLE_EDITOR,
            'password' => 'test-password-123',
            'password_confirmation' => 'test-password-123',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('study_programs', ['slug' => 'program-studi-uji']);
        $this->assertDatabaseHas('facilities', ['slug' => 'fasilitas-uji']);
        $this->assertDatabaseHas('hero_slides', ['title' => 'Sorotan Uji']);
        $this->assertDatabaseHas('pages', ['page_type' => 'greeting']);
        $this->assertDatabaseHas('site_links', ['label' => 'Sistem Akademik']);
        $this->assertDatabaseHas('researchers', ['slug' => 'dosen-uji']);
        $this->assertDatabaseHas('users', ['email' => 'editor-uji@example.test', 'role' => User::ROLE_EDITOR]);
    }

    public function test_admin_can_create_replace_and_delete_publication_files_on_default_disk(): void
    {
        config(['filesystems.default' => 'local']);
        Storage::fake(config('filesystems.default'));

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $program = StudyProgram::factory()->create();
        $firstAuthor = Researcher::factory()->create(['study_program_id' => $program->id]);
        $secondAuthor = Researcher::factory()->create(['study_program_id' => $program->id]);

        $response = $this->actingAs($admin)->post(route('admin.publications.store'), [
            'title' => 'Analisis Teknologi Lahan Basah',
            'abstract' => 'Penelitian contoh mengenai pemanfaatan teknologi di kawasan lahan basah.',
            'type' => 'Jurnal Nasional',
            'year' => now()->year,
            'study_program_id' => $program->id,
            'researchers' => [$secondAuthor->id, $firstAuthor->id],
            'doi' => '10.1234/portal.test.001',
            'publisher' => 'Jurnal Contoh',
            'published_at' => now()->toDateString(),
            'keywords' => 'lahan basah, teknologi',
            'citation_count' => 0,
            'status' => 'published',
            'file' => UploadedFile::fake()->create('naskah.pdf', 64, 'application/pdf'),
        ]);

        $response->assertRedirect(route('admin.publications.index'));

        $publication = Publication::query()->where('title', 'Analisis Teknologi Lahan Basah')->firstOrFail();
        $this->assertSame('analisis-teknologi-lahan-basah', $publication->slug);
        $this->assertSame([$secondAuthor->id, $firstAuthor->id], $publication->researchers->pluck('id')->all());
        $this->assertSame([1, 2], $publication->researchers->map(fn ($researcher) => $researcher->pivot->author_order)->all());
        $this->assertSame(['lahan basah', 'teknologi'], $publication->keywords);
        $disk = Storage::disk(config('filesystems.default'));
        $originalPath = $publication->file_path;
        $disk->assertExists($originalPath);

        $this->put(route('admin.publications.update', $publication), [
            'title' => 'Analisis Teknologi Lahan Basah',
            'abstract' => 'Penelitian contoh mengenai pemanfaatan teknologi di kawasan lahan basah.',
            'type' => 'Jurnal Nasional',
            'year' => now()->year,
            'study_program_id' => $program->id,
            'researchers' => [$secondAuthor->id, $firstAuthor->id],
            'status' => 'published',
            'file' => UploadedFile::fake()->create('naskah-baru.pdf', 64, 'application/pdf'),
        ])->assertRedirect(route('admin.publications.index'));

        $publication->refresh();
        $disk->assertMissing($originalPath);
        $disk->assertExists($publication->file_path);
        $newPath = $publication->file_path;

        $this->delete(route('admin.publications.destroy', $publication))
            ->assertRedirect(route('admin.publications.index'));

        $disk->assertMissing($newPath);
    }

    public function test_publication_search_matches_researcher_name_without_case_sensitivity(): void
    {
        $program = StudyProgram::factory()->create();
        $researcher = Researcher::factory()->create([
            'name' => 'Nadia Peneliti Contoh',
            'study_program_id' => $program->id,
        ]);
        $publication = Publication::factory()->create([
            'title' => 'Studi Aliran Air Perkotaan',
            'study_program_id' => $program->id,
            'status' => 'published',
        ]);
        $publication->researchers()->attach($researcher->id, ['author_order' => 1]);

        $this->get(route('publications.index', ['q' => 'nAdIa PeNeLiTi']))
            ->assertOk()
            ->assertSee('Studi Aliran Air Perkotaan');
    }

    public function test_draft_publications_are_not_visible_on_public_list_or_detail(): void
    {
        $draft = Publication::factory()->draft()->create([
            'title' => 'Naskah Rahasia yang Belum Terbit',
            'slug' => 'naskah-rahasia-draf',
        ]);

        $this->get(route('publications.index'))
            ->assertOk()
            ->assertDontSee('Naskah Rahasia yang Belum Terbit');

        $this->get(route('publications.show', $draft->slug))->assertNotFound();
    }

    public function test_duplicate_titles_receive_distinct_slugs(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $payload = [
            'post_type' => 'news',
            'title' => 'Judul Berita yang Sama',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan berita contoh.',
            'body' => 'Isi berita contoh.',
            'status' => 'draft',
        ];

        $this->actingAs($admin)->post(route('admin.posts.store'), $payload)->assertRedirect();
        $this->post(route('admin.posts.store'), $payload)->assertRedirect();

        $this->assertDatabaseHas('posts', ['slug' => 'judul-berita-yang-sama']);
        $this->assertDatabaseHas('posts', ['slug' => 'judul-berita-yang-sama-2']);
    }

    public function test_empty_publication_form_is_rejected_by_server_validation(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->post(route('admin.publications.store'), [])
            ->assertSessionHasErrors(['title', 'abstract', 'type', 'year', 'study_program_id', 'researchers', 'status']);
    }

    public function test_uploads_over_two_megabytes_are_rejected(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->post(route('admin.posts.store'), [
                'post_type' => 'news',
                'title' => 'Berita Dengan Gambar Terlalu Besar',
                'body' => 'Konten berita.',
                'status' => 'draft',
                'image' => UploadedFile::fake()->image('besar.jpg')->size(2049),
            ])
            ->assertSessionHasErrors('image');

        $this->assertDatabaseMissing('posts', ['title' => 'Berita Dengan Gambar Terlalu Besar']);
    }
}
