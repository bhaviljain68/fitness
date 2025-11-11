<?php

declare(strict_types=1);

namespace Database\Seeders\DevSeeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DevWorkoutSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        /** @var int $userId */
        $userId = (int) DB::table('users')->where('email', 'dev@example.com')->value('id');
        if (! $userId) {
            return;
        }

        $templates = [
            ['Full Body A', ['squat', 'bench-press', 'barbell-row'], 1],
            ['Full Body B', ['deadlift', 'overhead-press', 'pull-up'], 4],
        ];

        foreach ($templates as [$name, $exSlugs, $dow]) {
            /** @var int|null $tplId */
            $tplId = DB::table('session_templates')
                ->where('user_id', $userId)
                ->where('name', $name)
                ->value('id');
            if (! $tplId) {
                $tplId = DB::table('session_templates')->insertGetId([
                    'user_id' => $userId,
                    'name' => $name,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $pos = 0;
            foreach ($exSlugs as $slug) {
                /** @var int|null $exId */
                $exId = DB::table('exercises')->where('slug', $slug)->value('id');
                if ($exId) {
                    DB::table('session_template_items')->updateOrInsert(
                        [
                            'session_template_id' => $tplId,
                            'exercise_id' => $exId,
                        ],
                        [
                            'sets' => 3,
                            'reps' => 8,
                            'weight_kg' => null,
                            'rest_s' => 90,
                            'position' => $pos++,
                            'updated_at' => $now,
                            'created_at' => $now,
                        ]
                    );
                }
            }

            DB::table('plan_assignments')->updateOrInsert(
                [
                    'user_id' => $userId,
                    'session_template_id' => $tplId,
                    'dow' => $dow,
                ],
                [
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }
    }
}
