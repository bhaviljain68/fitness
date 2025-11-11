<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schema;

it('has nutrition/meds tables', function (): void
{
    foreach (['nutrition_items', 'nutrition_schedules', 'nutrition_events', 'nutrition_event_logs'] as $t) {
        expect(Schema::hasTable($t))->toBeTrue();
    }
});
