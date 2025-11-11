<?php

declare(strict_types=1);

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use App\Models\LabPanel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LabPanelController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $name = trim($data['name']);
        $slugBase = Str::slug($name);
        $slug = $slugBase;
        $i = 1;
        while (LabPanel::query()->where('slug', $slug)->exists()) {
            $slug = $slugBase.'-'.(++$i);
        }

        $panel = LabPanel::create([
            'name' => $name,
            'slug' => $slug,
        ]);

        return response()->json([
            'id' => $panel->id,
            'name' => $panel->name,
        ]);
    }
}
