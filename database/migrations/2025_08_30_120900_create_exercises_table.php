<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercises', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 120)->unique();
            $table->string('name', 160);
            $table->text('description');
            $table->text('instructions');
            $table->json('target_goals');
            $table->enum('level', ['beginner','intermediate','advanced'])->default('beginner');
            $table->string('equipment_needed', 64)->nullable();
            $table->json('muscle_groups')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['level', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercises');
    }
}; 