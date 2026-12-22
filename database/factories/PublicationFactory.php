<?php

namespace Database\Factories;

use App\Models\Publication;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Publication>
 */
class PublicationFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(8);

        return [
            'study_program_id' => StudyProgram::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('###'),
            'abstract' => fake()->paragraphs(2, true),
            'type' => fake()->randomElement(['Jurnal Internasional', 'Jurnal Nasional', 'Prosiding']),
            'year' => fake()->numberBetween(2020, now()->year),
            'doi' => '10.1234/portal.'.fake()->unique()->numerify('#####'),
            'publisher' => fake()->company(),
            'published_at' => fake()->date(),
            'file_path' => null,
            'keywords' => fake()->words(4),
            'status' => 'published',
            'citation_count' => fake()->numberBetween(0, 100),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => 'draft']);
    }
}
