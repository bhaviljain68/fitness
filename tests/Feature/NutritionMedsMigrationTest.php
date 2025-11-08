<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Schema;

it('has nutrition/meds tables', function (): void
{
    foreach (['items','schedules','instances','logs'] as $t) {
        expect(Schema::hasTable($t))->toBeTrue();
    }
});

