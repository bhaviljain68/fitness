<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('session_template_items', function (Blueprint $table): void
        {
            $table->id();
            $table->foreignId('session_template_id')->constrained('session_templates')->cascadeOnDelete();
            $table->foreignId('exercise_id')->constrained('exercises')->cascadeOnDelete();
            $table->unsignedInteger('sets')->default(3);
            $table->unsignedInteger('reps')->nullable();
            $table->decimal('weight_kg', 6, 2)->nullable();
            $table->unsignedInteger('rest_s')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->timestampsTz();

            $table->index(['session_template_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('session_template_items');
    }
};
