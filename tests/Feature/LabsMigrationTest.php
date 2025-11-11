<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schema;

it('has lab tables', function (): void
{
    foreach (['lab_params', 'lab_panels', 'lab_panel_params', 'lab_runs', 'lab_values'] as $t) {
        expect(Schema::hasTable($t))->toBeTrue();
    }
});

it('lab_params has essential columns', function (): void
{
    $cols = Schema::getColumnListing('lab_params');
    foreach (['id', 'slug', 'name', 'unit', 'ref_low', 'ref_high', 'created_at', 'updated_at'] as $c) {
        expect($cols)->toContain($c);
    }
});

it('lab_runs has essential columns', function (): void
{
    $cols = Schema::getColumnListing('lab_runs');
    foreach (['id', 'user_id', 'lab_panel_id', 'run_at', 'provider', 'pdf_path', 'created_at', 'updated_at'] as $c) {
        expect($cols)->toContain($c);
    }
});
