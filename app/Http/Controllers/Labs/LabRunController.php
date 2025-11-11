<?php

declare(strict_types=1);

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use App\Http\Requests\Labs\StoreLabRunRequest;
use App\Models\LabPanel;
use App\Models\LabRun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class LabRunController extends Controller
{
    public function index(): Response
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        $runs = LabRun::query()
            ->with(['panel:id,name'])
            ->where('user_id', $user->id)
            ->orderByDesc('run_at')
            ->paginate(15);

        return Inertia::render('labs/Index', [
            'runs' => $runs,
        ]);
    }

    public function create(): Response
    {
        $panels = LabPanel::query()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn ($p) => ['id' => $p->id, 'name' => $p->name]);

        return Inertia::render('labs/Create', [
            'panels' => $panels,
        ]);
    }

    public function store(StoreLabRunRequest $request): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        /** @var array{lab_panel_id?:int|null, provider?:string|null, run_at_local:string} $data */
        $data = $request->validated();

        $tz = (string) ($user->tz ?: 'UTC');
        $runAtUtc = Carbon::parse($data['run_at_local'], $tz)->utc();

        LabRun::create([
            'user_id' => $user->id,
            'lab_panel_id' => $data['lab_panel_id'] ?? null,
            'provider' => $data['provider'] ?? null,
            'run_at' => $runAtUtc,
        ]);

        return to_route('labs.index');
    }
}
