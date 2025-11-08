<?php
declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table): void
        {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->string('schedule_type'); // daily|every_n_days|weekdays
            $table->unsignedInteger('interval_days')->nullable();
            $table->json('weekdays')->nullable(); // e.g., [1,2,3] (Mon..Sun as 1..7)
            $table->timestampTz('start_at')->nullable();
            $table->boolean('active')->default(true);
            $table->timestampsTz();

            $table->index(['user_id', 'item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};

