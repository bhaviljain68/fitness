<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercises', function (Blueprint $table): void
        {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('category')->nullable();
            $table->string('equipment')->nullable();
            $table->boolean('unilateral')->default(false);
            $table->unsignedInteger('default_rest_s')->default(60);
            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercises');
    }
};
