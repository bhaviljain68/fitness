<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nutrition_items', function (Blueprint $table): void
        {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('nutrition_item_type')->default('supplement'); // supplement|medication|nutrition
            $table->text('notes')->nullable();
            $table->timestampsTz();

            $table->index(['user_id', 'nutrition_item_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nutrition_items');
    }
};
