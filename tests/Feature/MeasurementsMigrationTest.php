<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schema;

it('has measurements table with expected columns', function (): void
{
    expect(Schema::hasTable('measurements'))->toBeTrue();
    $columns = Schema::getColumnListing('measurements');
    foreach ([
        'id', 'user_id', 'measured_at', 'weight_kg', 'waist_cm', 'neck_cm', 'chest_cm', 'hips_cm', 'shoulders_cm',
        'bicep_cm', 'forearm_cm', 'wrist_cm', 'thigh_cm', 'calf_cm', 'photo_path', 'created_at', 'updated_at',
    ] as $col) {
        expect($columns)->toContain($col);
    }
});
