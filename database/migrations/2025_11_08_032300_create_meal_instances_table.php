<?php
declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meal_instances', function (Blueprint $table): void
        {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('meal_template_id')->nullable()->constrained('meal_templates')->nullOnDelete();
            $table->timestampTz('scheduled_at');
            $table->string('status')->default('pending'); // pending|success|skipped|cheat
            $table->timestampsTz();

            $table->index(['user_id', 'scheduled_at']);
            $table->index(['status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meal_instances');
    }
};

