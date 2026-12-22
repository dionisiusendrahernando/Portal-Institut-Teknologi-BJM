<?php

namespace Tests\Feature;

use App\Models\Publication;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;
use Tests\TestCase;

class PortalDatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_demo_catalog_and_configured_admin_idempotently(): void
    {
        config([
            'portal.admin.email' => 'admin@example.test',
            'portal.admin.password' => 'test-only-password',
        ]);

        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('study_programs', 5);
        $this->assertDatabaseCount('researchers', 6);
        $this->assertDatabaseCount('publications', 12);
        $this->assertDatabaseCount('publication_researcher', 24);
        $this->assertDatabaseCount('users', 1);

        $admin = User::query()->where('email', 'admin@example.test')->firstOrFail();
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('test-only-password', $admin->password));

        $publication = Publication::query()->where('slug', 'prediksi-genangan-banjarmasin')->firstOrFail();
        $this->assertSame([1, 2], $publication->researchers->map(
            fn ($researcher) => $researcher->pivot->author_order,
        )->all());
        $this->assertSame(11, Publication::query()->published()->count());
    }

    public function test_admin_seed_requires_environment_configuration(): void
    {
        config([
            'portal.admin.email' => null,
            'portal.admin.password' => null,
        ]);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Set ADMIN_EMAIL');

        $this->seed(AdminUserSeeder::class);
    }
}
