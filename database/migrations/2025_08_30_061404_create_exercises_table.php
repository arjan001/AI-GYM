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
        Schema::create('exercises', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 120)->unique();
            $table->string('title', 160);
            $table->string('body_region', 64)->index(); // legs core back chest shoulders arms full
            $table->string('equipment', 64)->default('bodyweight'); // bodyweight dumbbell band barbell machine
            $table->enum('level', ['beginner','intermediate','advanced'])->default('beginner');
            $table->json('target_goals')->nullable(); // strength mobility fat_loss rehab
            $table->json('contraindications')->nullable(); // lumbago knee_pain etc
            $table->text('cues')->nullable(); // short coaching cues
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exercises');
    }
};
