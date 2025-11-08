<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schema;

it('has push_subscriptions table', function (): void
{
    expect(Schema::hasTable('push_subscriptions'))->toBeTrue();
});
