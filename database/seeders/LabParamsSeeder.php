<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LabParamsSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $params = [
            // CBC
            ['wbc', 'WBC', '10^3/uL', 4.0, 11.0],
            ['rbc', 'RBC', '10^6/uL', 4.2, 5.9],
            ['hgb', 'Hemoglobin', 'g/dL', 12.0, 17.5],
            ['hct', 'Hematocrit', '%', 36.0, 50.0],
            ['plt', 'Platelets', '10^3/uL', 150.0, 450.0],
            // BMP/CMP
            ['na', 'Sodium', 'mmol/L', 135.0, 145.0],
            ['k', 'Potassium', 'mmol/L', 3.5, 5.1],
            ['cl', 'Chloride', 'mmol/L', 98.0, 107.0],
            ['co2', 'CO2 (Bicarbonate)', 'mmol/L', 22.0, 29.0],
            ['bun', 'BUN', 'mg/dL', 7.0, 20.0],
            ['creatinine', 'Creatinine', 'mg/dL', 0.6, 1.3],
            ['glucose-fasting', 'Glucose (Fasting)', 'mg/dL', 70.0, 99.0],
            // Lipids
            ['tc', 'Total Cholesterol', 'mg/dL', 0.0, 200.0],
            ['ldl-c', 'LDL Cholesterol', 'mg/dL', 0.0, 130.0],
            ['hdl-c', 'HDL Cholesterol', 'mg/dL', 40.0, 90.0],
            ['tg', 'Triglycerides', 'mg/dL', 0.0, 150.0],
            // Glycemic
            ['hba1c', 'HbA1c', '%', 4.0, 5.6],
            // Thyroid
            ['tsh', 'TSH', 'uIU/mL', 0.4, 4.0],
            // Vitamins
            ['vitamin-d-25oh', '25-OH Vitamin D', 'ng/mL', 30.0, 100.0],
            ['vitamin-b12', 'Vitamin B12', 'pg/mL', 200.0, 900.0],
        ];

        $inserts = [];
        foreach ($params as [$slug, $name, $unit, $low, $high]) {
            $inserts[] = [
                'slug' => $slug,
                'name' => $name,
                'unit' => $unit,
                'ref_low' => $low,
                'ref_high' => $high,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('lab_params')->upsert($inserts, uniqueBy: ['slug']);
    }
}
