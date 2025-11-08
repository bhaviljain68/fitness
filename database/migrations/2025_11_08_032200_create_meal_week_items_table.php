<?php
declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meal_week_items', function (Blueprint $table): void
        {
            $table->id();
            $table->foreignId('meal_week_template_id')->constrained('meal_week_templates')->cascadeOnDelete();
            $table->unsignedTinyInteger('dow'); // 0..6
            $table->string('title');
            $table->timeTz('time_of_day')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->timestampsTz();

            $table->index(['meal_week_template_id', 'dow', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meal_week_items');
    }
};

