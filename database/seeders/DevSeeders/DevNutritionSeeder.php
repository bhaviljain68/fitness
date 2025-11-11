<?php

declare(strict_types=1);

namespace Database\Seeders\DevSeeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DevNutritionSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        /** @var int $userId */
        $userId = (int) DB::table('users')->where('email', 'dev@example.com')->value('id');
        if (! $userId) {
            return;
        }

        $items = [
            ['Vitamin D3', 'supplement'],
            ['Magnesium Glycinate', 'supplement'],
        ];

        foreach ($items as [$name, $type]) {
            /** @var int|null $itemId */
            $itemId = DB::table('nutrition_items')->where('user_id', $userId)->where('name', $name)->value('id');
            if (! $itemId) {
                $itemId = DB::table('nutrition_items')->insertGetId([
                    'user_id' => $userId,
                    'name' => $name,
                    'nutrition_item_type' => $type,
                    'notes' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            DB::table('nutrition_schedules')->updateOrInsert(
                [
                    'user_id' => $userId,
                    'nutrition_item_id' => $itemId,
                    'nutrition_schedule_type' => 'daily',
                ],
                [
                    'interval_days' => null,
                    'weekdays' => null,
                    'start_at' => $now,
                    'active' => true,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }
    }
}
