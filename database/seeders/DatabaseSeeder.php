<?php

namespace Database\Seeders;

use Database\Seeders\DevSeeders\DevMealSeeder;
use Database\Seeders\DevSeeders\DevNutritionSeeder;
use Database\Seeders\DevSeeders\DevUserSeeder;
use Database\Seeders\DevSeeders\DevWorkoutSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ExerciseSeeder::class,
            LabParamsSeeder::class,
            LabPanelsSeeder::class,
        ]);

        if (app()->environment('local')) {
            $this->call([
                DevUserSeeder::class,
                DevWorkoutSeeder::class,
                DevNutritionSeeder::class,
                DevMealSeeder::class,
            ]);
        }
    }
}
