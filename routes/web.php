<?php

use App\Http\Controllers\PushSubscriptionController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function ()
{
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function ()
{
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/settings.php';

Route::middleware(['auth'])->group(function ()
{
    Route::post('/push/subscribe', [PushSubscriptionController::class, 'store'])
        ->withoutMiddleware([VerifyCsrfToken::class])
        ->name('push.subscribe');

    Route::delete('/push/unsubscribe', [PushSubscriptionController::class, 'destroy'])
        ->withoutMiddleware([VerifyCsrfToken::class])
        ->name('push.unsubscribe');
});
