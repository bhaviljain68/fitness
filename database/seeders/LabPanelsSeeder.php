<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LabPanelsSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $panels = [
            'cbc' => [
                'name' => 'Complete Blood Count (CBC)',
                'params' => ['wbc', 'rbc', 'hgb', 'hct', 'plt'],
            ],
            'cmp' => [
                'name' => 'Comprehensive Metabolic Panel (CMP)',
                'params' => ['na', 'k', 'cl', 'co2', 'bun', 'creatinine', 'glucose-fasting'],
            ],
            'lipid-panel' => [
                'name' => 'Lipid Panel',
                'params' => ['tc', 'ldl-c', 'hdl-c', 'tg'],
            ],
            'thyroid' => [
                'name' => 'Thyroid',
                'params' => ['tsh'],
            ],
            'vitamins' => [
                'name' => 'Vitamins',
                'params' => ['vitamin-d-25oh', 'vitamin-b12'],
            ],
        ];

        foreach ($panels as $slug => $panel) {
            DB::table('lab_panels')->upsert([
                'slug' => $slug,
                'name' => $panel['name'],
                'created_at' => $now,
                'updated_at' => $now,
            ], uniqueBy: ['slug']);

            /** @var int|null $panelId */
            $panelId = DB::table('lab_panels')->where('slug', $slug)->value('id');

            $position = 0;
            foreach ($panel['params'] as $paramSlug) {
                /** @var int|null $paramId */
                $paramId = DB::table('lab_params')->where('slug', $paramSlug)->value('id');
                if ($paramId) {
                    DB::table('lab_panel_params')->updateOrInsert(
                        [
                            'lab_panel_id' => $panelId,
                            'lab_param_id' => $paramId,
                        ],
                        [
                            'position' => $position++,
                            'updated_at' => $now,
                            'created_at' => $now,
                        ]
                    );
                }
            }
        }
    }
}
