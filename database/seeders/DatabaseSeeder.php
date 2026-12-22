<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            StudyProgramSeeder::class,
            ResearcherSeeder::class,
            PublicationSeeder::class,
            PageSeeder::class,
            HeroSlideSeeder::class,
            FacilitySeeder::class,
            PostSeeder::class,
        ]);
    }
}
