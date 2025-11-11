<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware(['auth', 'verified'])->group(function ()
{
    Route::get('/workouts', function ()
    {
        return Inertia::render('workouts/Index');
    })->name('workouts.index');
});
