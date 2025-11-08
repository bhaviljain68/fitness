<?php
declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_runs', function (Blueprint $table): void
        {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lab_panel_id')->nullable()->constrained('lab_panels')->nullOnDelete();
            $table->timestampTz('run_at');
            $table->string('provider')->nullable();
            $table->string('pdf_path')->nullable();
            $table->timestampsTz();

            $table->index(['user_id', 'run_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_runs');
    }
};

