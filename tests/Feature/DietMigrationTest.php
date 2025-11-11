<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schema;

it('has diet tables', function (): void
{
    foreach (['meal_templates', 'meal_week_templates', 'meal_week_items', 'meal_instances', 'meal_logs'] as $t) {
        expect(Schema::hasTable($t))->toBeTrue();
    }
});
