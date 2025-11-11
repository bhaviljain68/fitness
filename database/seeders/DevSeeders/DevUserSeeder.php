<?php

declare(strict_types=1);

namespace Database\Seeders\DevSeeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DevUserSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        /** @var int|null $userId */
        $userId = DB::table('users')->where('email', 'dev@example.com')->value('id');
        if (! $userId) {
            DB::table('users')->insert([
                'name' => 'Dev User',
                'email' => 'dev@example.com',
                'password' => Hash::make('password'),
                'tz' => 'Asia/Kolkata',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
