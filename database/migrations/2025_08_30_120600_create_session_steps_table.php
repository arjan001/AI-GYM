<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('session_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('sessions')->cascadeOnDelete();
            $table->foreignId('exercise_id')->constrained()->cascadeOnDelete();
            $table->json('prescribed');
            $table->unsignedTinyInteger('order_index')->default(0);
            $table->string('status')->default('pending');
            $table->integer('current_set')->default(1);
            $table->integer('sets_completed')->default(0);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['session_id','order_index']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('session_steps');
    }
}; 