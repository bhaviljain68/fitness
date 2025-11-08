<?php
declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_values', function (Blueprint $table): void
        {
            $table->id();
            $table->foreignId('lab_run_id')->constrained('lab_runs')->cascadeOnDelete();
            $table->foreignId('lab_param_id')->constrained('lab_params')->cascadeOnDelete();
            $table->decimal('value', 12, 4)->nullable();
            $table->boolean('flag_high')->default(false);
            $table->boolean('flag_low')->default(false);
            $table->timestampsTz();

            $table->unique(['lab_run_id', 'lab_param_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_values');
    }
};

