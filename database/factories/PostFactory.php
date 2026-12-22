<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(6);

        return [
            'user_id' => User::factory(),
            'post_type' => 'news',
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('###'),
            'category' => fake()->randomElement(['Akademik', 'Riset & Inovasi', 'Kemahasiswaan']),
            'excerpt' => fake()->sentence(),
            'body' => fake()->paragraphs(3, true),
            'image_path' => null,
            'status' => 'draft',
            'published_at' => null,
        ];
    }

    public function announcement(): static
    {
        return $this->state(fn () => ['post_type' => 'announcement']);
    }

    public function published(): static
    {
        return $this->state(fn () => ['status' => 'published', 'published_at' => now()]);
    }
}
