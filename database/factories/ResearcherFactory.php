<?php

namespace Database\Factories;

use App\Models\Researcher;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Researcher>
 */
class ResearcherFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->name();

        return [
            'study_program_id' => StudyProgram::factory(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('##'),
            'academic_title' => fake()->randomElement(['M.Kom.', 'M.T.', 'M.Eng.']),
            'position' => fake()->randomElement(['Asisten Ahli', 'Lektor', 'Lektor Kepala']),
            'nidn' => fake()->unique()->numerify('##########'),
            'email' => fake()->unique()->safeEmail(),
            'bio' => fake()->paragraph(),
            'photo_path' => null,
            'expertise' => fake()->words(3),
            'education' => [],
            'is_active' => true,
        ];
    }
}
