<?php

declare(strict_types=1);

use App\Jobs\ReminderDispatchJob;
use Illuminate\Contracts\Queue\ShouldQueue;

it('implements ShouldQueue', function (): void
{
    $job = new ReminderDispatchJob;
    expect($job)->toBeInstanceOf(ShouldQueue::class);
});
