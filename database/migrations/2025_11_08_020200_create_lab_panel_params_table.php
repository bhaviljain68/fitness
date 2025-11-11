<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_panel_params', function (Blueprint $table): void
        {
            $table->id();
            $table->foreignId('lab_panel_id')->constrained('lab_panels')->cascadeOnDelete();
            $table->foreignId('lab_param_id')->constrained('lab_params')->cascadeOnDelete();
            $table->unsignedInteger('position')->default(0);
            $table->timestampsTz();

            $table->unique(['lab_panel_id', 'lab_param_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_panel_params');
    }
};
