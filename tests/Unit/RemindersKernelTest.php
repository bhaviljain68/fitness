<?php

declare(strict_types=1);

use App\Services\Reminders\RemindersKernel;

it('returns dispatched count from scanAndDispatch', function (): void
{
    $kernel = new RemindersKernel;
    expect($kernel->scanAndDispatch())->toBeInt();
});
