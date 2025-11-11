<?php

declare(strict_types=1);

namespace Database\Seeders\DevSeeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DevMealSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        /** @var int $userId */
        $userId = (int) DB::table('users')->where('email', 'dev@example.com')->value('id');
        if (! $userId) {
            return;
        }

        $mealTemplateId = (int) DB::table('meal_templates')->insertGetId([
            'user_id' => $userId,
            'name' => 'Standard Day',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $weekId = (int) DB::table('meal_week_templates')->insertGetId([
            'user_id' => $userId,
            'name' => 'Week A',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('meal_week_items')->insert([
            [
                'meal_week_template_id' => $weekId,
                'dow' => 1,
                'title' => 'Breakfast',
                'time_of_day' => '08:00:00+00',
                'position' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'meal_week_template_id' => $weekId,
                'dow' => 1,
                'title' => 'Lunch',
                'time_of_day' => '13:00:00+00',
                'position' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
