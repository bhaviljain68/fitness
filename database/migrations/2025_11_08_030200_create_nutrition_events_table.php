<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nutrition_events', function (Blueprint $table): void
        {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('nutrition_item_id')->constrained('nutrition_items')->cascadeOnDelete();
            $table->foreignId('nutrition_schedule_id')->nullable()->constrained('nutrition_schedules')->nullOnDelete();
            $table->timestampTz('scheduled_at');
            $table->string('status')->default('pending'); // pending|taken|snoozed|skipped
            $table->timestampsTz();

            $table->index(['user_id', 'scheduled_at']);
            $table->index(['status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nutrition_events');
    }
};
