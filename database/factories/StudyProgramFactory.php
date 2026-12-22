<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name),
            'degree' => 'Sarjana (S1)',
            'description' => fake()->paragraph(),
            'accreditation' => fake()->randomElement(['Baik', 'Baik Sekali', 'Unggul']),
            'is_active' => true,
        ];
    }
}
