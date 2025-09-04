<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_step_id')->constrained('session_steps')->cascadeOnDelete();
            $table->unsignedTinyInteger('difficulty_score'); // 1 to 10
            $table->unsignedSmallInteger('reps_done')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['session_step_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feedback');
    }
};
