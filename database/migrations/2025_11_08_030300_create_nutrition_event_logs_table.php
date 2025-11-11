<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nutrition_event_logs', function (Blueprint $table): void
        {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('nutrition_event_id')->constrained('nutrition_events')->cascadeOnDelete();
            $table->string('nutrition_action'); // taken|snooze|skip
            $table->timestampTz('acted_at');
            $table->json('meta')->nullable();
            $table->timestampsTz();

            $table->index(['user_id', 'acted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nutrition_event_logs');
    }
};
