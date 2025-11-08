<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

it('seeds exercises and lab params', function (): void
{
    Artisan::call('db:seed', ['--class' => Database\Seeders\ExerciseSeeder::class]);
    Artisan::call('db:seed', ['--class' => Database\Seeders\LabParamsSeeder::class]);

    $bench = DB::table('exercises')->where('slug', 'bench-press')->exists();
    $hba1c = DB::table('lab_params')->where('slug', 'hba1c')->exists();

    expect($bench)->toBeTrue();
    expect($hba1c)->toBeTrue();
});
