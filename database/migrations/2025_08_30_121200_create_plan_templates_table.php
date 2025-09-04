<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plan_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->text('description');
            $table->enum('goal', ['strength','mobility','fat_loss','rehab'])->index();
            $table->enum('difficulty_level', ['beginner','intermediate','advanced'])->default('beginner');
            $table->unsignedSmallInteger('estimated_duration_min')->default(30);
            $table->json('exercises')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['goal', 'difficulty_level', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_templates');
    }
}; 