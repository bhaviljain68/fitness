<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware(['auth', 'verified'])->group(function ()
{
    Route::get('/meals', function ()
    {
        return Inertia::render('meals/Index');
    })->name('meals.index');
});
