<?php

declare(strict_types=1);

use App\Services\Reminders\RemindersKernel;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function ()
{
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Every minute: scan and dispatch reminder jobs (UTC schedule)
Schedule::call(function (): void
{
    app(RemindersKernel::class)->scanAndDispatch();
})->everyMinute();
