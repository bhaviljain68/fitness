<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meal_logs', function (Blueprint $table): void
        {
            $table->id();
            $table->foreignId('meal_instance_id')->constrained('meal_instances')->cascadeOnDelete();
            $table->string('action'); // success|skip|cheat
            $table->timestampTz('acted_at');
            $table->json('meta')->nullable();
            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meal_logs');
    }
};
