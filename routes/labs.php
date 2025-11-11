<?php

declare(strict_types=1);

use App\Http\Controllers\Labs\LabPanelController;
use App\Http\Controllers\Labs\LabRunController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function ()
{
    Route::get('/labs', [LabRunController::class, 'index'])->name('labs.index');
    Route::get('/labs/create', [LabRunController::class, 'create'])->name('labs.create');
    Route::post('/labs', [LabRunController::class, 'store'])->name('labs.store');
    Route::post('/labs/panels', [LabPanelController::class, 'store'])->name('labs.panels.store');
});
