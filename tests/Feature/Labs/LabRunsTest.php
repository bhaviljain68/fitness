<?php

declare(strict_types=1);

use App\Models\User;
use Database\Seeders\LabPanelsSeeder;
use Database\Seeders\LabParamsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

use function Pest\Laravel\seed;

uses(RefreshDatabase::class);

it('shows runs list page for authenticated users', function (): void
{
    $user = User::factory()->create(['tz' => 'Asia/Kolkata']);
    seed([LabParamsSeeder::class, LabPanelsSeeder::class]);

    $response = $this->actingAs($user)->withHeader('X-Inertia', 'true')->get('/labs');

    if ($response->status() === 409) {
        $location = $response->headers->get('X-Inertia-Location');
        expect(is_string($location))->toBeTrue();
        expect(str_ends_with((string) $location, '/labs'))->toBeTrue();
    } else {
        $response->assertOk();
    }
});

it('creates a lab run with UTC conversion', function (): void
{
    $user = User::factory()->create(['tz' => 'Asia/Kolkata']);
    seed([LabParamsSeeder::class, LabPanelsSeeder::class]);

    // Pick any existing panel
    $panelId = (int) DB::table('lab_panels')->value('id');

    $local = '2025-01-01T10:00:00'; // 10:00 Asia/Kolkata = 04:30 UTC
    $expectedUtc = Carbon::parse($local, 'Asia/Kolkata')->utc();

    $response = $this->actingAs($user)->post('/labs', [
        'lab_panel_id' => $panelId,
        'provider' => 'Quest',
        'run_at_local' => $local,
    ]);

    $response->assertRedirect('/labs');

    $this->assertDatabaseHas('lab_runs', [
        'user_id' => $user->id,
        'lab_panel_id' => $panelId,
        'provider' => 'Quest',
        'run_at' => $expectedUtc->toDateTimeString(),
    ]);
});
