<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware(['auth', 'verified'])->group(function ()
{
    Route::get('/nutrition', function ()
    {
        return Inertia::render('nutrition/Index');
    })->name('nutrition.index');
});
