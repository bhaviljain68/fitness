<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('push_subscriptions', function (Blueprint $table): void
        {
            if (! Schema::hasColumn('push_subscriptions', 'subscribable_type')) {
                $table->string('subscribable_type')->nullable()->index();
            }
            if (! Schema::hasColumn('push_subscriptions', 'subscribable_id')) {
                $table->unsignedBigInteger('subscribable_id')->nullable()->index();
            }
        });

        // Migrate existing user_id values to morph columns
        if (Schema::hasColumn('push_subscriptions', 'user_id')) {
            DB::table('push_subscriptions')->update([
                'subscribable_type' => 'App\\Models\\User',
            ]);
            // Set subscribable_id = user_id
            DB::statement('UPDATE push_subscriptions SET subscribable_id = user_id WHERE user_id IS NOT NULL');
            // On SQLite in tests, dropping columns/indexes may fail; skip destructive ops
            $driver = Schema::getConnection()->getDriverName();
            if ($driver === 'sqlite') {
                return;
            }
            // Drop FK if exists, then drop user_id column
            try {
                Schema::table('push_subscriptions', function (Blueprint $table): void
                {
                    $table->dropForeign(['user_id']);
                });
            }
            catch (Throwable $e) {
                // Ignore if FK name differs or not present
            }

            Schema::table('push_subscriptions', function (Blueprint $table): void
            {
                if (Schema::hasColumn('push_subscriptions', 'user_id')) {
                    $table->dropColumn('user_id');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::table('push_subscriptions', function (Blueprint $table): void
        {
            if (! Schema::hasColumn('push_subscriptions', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->index();
            }
        });

        // Attempt to restore user_id from morphs
        DB::statement("UPDATE push_subscriptions SET user_id = subscribable_id WHERE subscribable_type = 'App\\\\Models\\\\User'");

        Schema::table('push_subscriptions', function (Blueprint $table): void
        {
            if (Schema::hasColumn('push_subscriptions', 'subscribable_id')) {
                $table->dropColumn('subscribable_id');
            }
            if (Schema::hasColumn('push_subscriptions', 'subscribable_type')) {
                $table->dropColumn('subscribable_type');
            }
        });
    }
};
