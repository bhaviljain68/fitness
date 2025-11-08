<?php
declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plan_assignments', function (Blueprint $table): void
        {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('session_template_id')->constrained('session_templates')->cascadeOnDelete();
            $table->unsignedTinyInteger('dow'); // 0=Sun .. 6=Sat
            $table->timestampsTz();

            $table->unique(['user_id', 'session_template_id', 'dow']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_assignments');
    }
};

