<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'page_type' => fake()->unique()->slug(2),
            'title' => fake()->sentence(4),
            'content' => fake()->paragraphs(4, true),
            'status' => 'draft',
        ];
    }
}
