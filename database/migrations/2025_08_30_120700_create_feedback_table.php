<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('session_id')->constrained('sessions')->cascadeOnDelete();
            $table->foreignId('exercise_id')->constrained()->cascadeOnDelete();
            $table->string('feedback_type');
            $table->unsignedTinyInteger('feedback_score');
            $table->text('feedback_text')->nullable();
            $table->timestamp('feedback_date')->useCurrent();
            $table->timestamps();
            $table->index(['session_id', 'exercise_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feedback');
    }
}; 