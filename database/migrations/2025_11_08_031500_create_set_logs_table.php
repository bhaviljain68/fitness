<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('set_logs', function (Blueprint $table): void
        {
            $table->id();
            $table->foreignId('session_instance_id')->constrained('session_instances')->cascadeOnDelete();
            $table->foreignId('exercise_id')->constrained('exercises')->cascadeOnDelete();
            $table->unsignedInteger('set_number');
            $table->unsignedInteger('reps')->nullable();
            $table->decimal('weight_kg', 6, 2)->nullable();
            $table->unsignedInteger('rest_s')->nullable();
            $table->timestampTz('performed_at')->nullable();
            $table->timestampsTz();

            $table->unique(['session_instance_id', 'exercise_id', 'set_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('set_logs');
    }
};
