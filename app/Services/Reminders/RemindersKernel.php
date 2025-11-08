<?php

declare(strict_types=1);

namespace App\Services\Reminders;

use App\Jobs\ReminderDispatchJob;

class RemindersKernel
{
    /**
     * Scan for due reminder instances and dispatch jobs.
     *
     * Returns the number of jobs dispatched.
     */
    public function scanAndDispatch(): int
    {
        // Placeholder: integration with schedules/instances will be added later.
        // For now, this no-ops and returns 0 dispatched jobs.
        // ReminderDispatchJob::dispatch();
        return 0;
    }
}
