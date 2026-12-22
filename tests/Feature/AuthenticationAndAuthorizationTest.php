<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Publication;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class AuthenticationAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_log_in_and_out_but_public_registration_does_not_exist(): void
    {
        $user = User::factory()->create([
            'email' => 'editor@example.test',
            'password' => 'correct-password',
            'role' => User::ROLE_EDITOR,
        ]);

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));

        $this->get(route('login'))->assertOk();
        $this->get('/register')->assertNotFound();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'correct-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->get(route('admin.dashboard'))->assertOk();

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_login_attempts_are_limited_per_email_and_ip(): void
    {
        User::factory()->create([
            'email' => 'limited@example.test',
            'password' => 'correct-password',
        ]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.store'), [
                'email' => 'limited@example.test',
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $this->post(route('login.store'), [
            'email' => 'limited@example.test',
            'password' => 'wrong-password',
        ])->assertTooManyRequests();
    }

    public function test_editor_is_limited_to_news_announcements_and_publications(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);
        $news = Post::factory()->create(['user_id' => $editor->id, 'post_type' => 'news']);
        $announcement = Post::factory()->announcement()->create(['user_id' => $editor->id]);
        $otherPostType = Post::factory()->create(['user_id' => $editor->id, 'post_type' => 'page']);
        $publication = Publication::factory()->create();

        $this->assertTrue(Gate::forUser($editor)->allows('viewAny', Post::class));
        $this->assertTrue(Gate::forUser($editor)->allows('update', $news));
        $this->assertTrue(Gate::forUser($editor)->allows('update', $announcement));
        $this->assertFalse(Gate::forUser($editor)->allows('update', $otherPostType));
        $this->assertTrue(Gate::forUser($editor)->allows('create', [Post::class, 'news']));
        $this->assertTrue(Gate::forUser($editor)->allows('create', [Post::class, 'announcement']));
        $this->assertFalse(Gate::forUser($editor)->allows('create', [Post::class, 'page']));
        $this->assertTrue(Gate::forUser($editor)->allows('update', $publication));
        $this->assertFalse(Gate::forUser($editor)->allows('viewAny', User::class));
        $this->assertFalse(Gate::forUser($editor)->allows('viewAny', StudyProgram::class));

        $this->actingAs($editor)->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_admin_is_authorized_for_all_registered_policies(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $internalPost = Post::factory()->create(['post_type' => 'internal']);
        $publication = Publication::factory()->create();

        $this->assertTrue(Gate::forUser($admin)->allows('update', $internalPost));
        $this->assertTrue(Gate::forUser($admin)->allows('delete', $publication));
        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', User::class));
        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', StudyProgram::class));

        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
    }
}
