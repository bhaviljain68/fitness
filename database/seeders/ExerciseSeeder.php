<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExerciseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $rows = [
            ['bench-press', 'Barbell Bench Press', 'chest', 'barbell', false, 120],
            ['incline-dumbbell-press', 'Incline Dumbbell Press', 'chest', 'dumbbells', false, 90],
            ['push-up', 'Push-up', 'chest', 'bodyweight', false, 60],
            ['squat', 'Back Squat', 'legs', 'barbell', false, 180],
            ['front-squat', 'Front Squat', 'legs', 'barbell', false, 180],
            ['leg-press', 'Leg Press', 'legs', 'machine', false, 120],
            ['romanian-deadlift', 'Romanian Deadlift', 'hamstrings', 'barbell', false, 150],
            ['deadlift', 'Deadlift', 'back', 'barbell', false, 180],
            ['lat-pulldown', 'Lat Pulldown', 'back', 'machine', false, 90],
            ['pull-up', 'Pull-up', 'back', 'bodyweight', false, 90],
            ['barbell-row', 'Barbell Row', 'back', 'barbell', false, 120],
            ['seated-cable-row', 'Seated Cable Row', 'back', 'cable', false, 90],
            ['overhead-press', 'Overhead Press', 'shoulders', 'barbell', false, 120],
            ['lateral-raise', 'Lateral Raise', 'shoulders', 'dumbbells', false, 60],
            ['face-pull', 'Face Pull', 'shoulders', 'cable', false, 60],
            ['barbell-curl', 'Barbell Curl', 'biceps', 'barbell', false, 60],
            ['dumbbell-curl', 'Dumbbell Curl', 'biceps', 'dumbbells', true, 60],
            ['triceps-pushdown', 'Triceps Pushdown', 'triceps', 'cable', false, 60],
            ['skullcrusher', 'Skullcrusher', 'triceps', 'barbell', false, 90],
            ['hip-thrust', 'Hip Thrust', 'glutes', 'barbell', false, 120],
            ['calf-raise', 'Calf Raise', 'calves', 'machine', false, 60],
        ];

        $inserts = [];
        foreach ($rows as [$slug, $name, $category, $equipment, $unilateral, $rest]) {
            $inserts[] = [
                'slug' => $slug,
                'name' => $name,
                'category' => $category,
                'equipment' => $equipment,
                'unilateral' => $unilateral,
                'default_rest_s' => $rest,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('exercises')->upsert($inserts, uniqueBy: ['slug']);
    }
}
