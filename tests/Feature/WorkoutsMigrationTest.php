<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schema;

it('has workout tables', function (): void
{
    foreach (['exercises', 'session_templates', 'session_template_items', 'plan_assignments', 'session_instances', 'set_logs'] as $t) {
        expect(Schema::hasTable($t))->toBeTrue();
    }
});
