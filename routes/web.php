<?php

use App\Http\Controllers\PushSubscriptionController;
use Illuminate\Http\Request;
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
require __DIR__.'/labs.php';
require __DIR__.'/measurements.php';
require __DIR__.'/nutrition.php';
require __DIR__.'/meals.php';
require __DIR__.'/workouts.php';

// CSRF/session warm-up utilities (public, GET only)
Route::get('/csrf/ping', function (Request $request)
{
    $request->session()->put('_csrf_ping', time());

    return response()->noContent();
})->name('csrf.ping');

Route::get('/csrf/token', function ()
{
    return response()->json(['token' => csrf_token()]);
})->name('csrf.token');

Route::middleware(['auth'])->group(function ()
{
    Route::post('/push/subscribe', [PushSubscriptionController::class, 'store'])
        ->name('push.subscribe');

    Route::delete('/push/unsubscribe', [PushSubscriptionController::class, 'destroy'])
        ->name('push.unsubscribe');
});
