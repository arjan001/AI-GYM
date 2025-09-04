<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('date')->index();
            $table->enum('goal', ['strength','mobility','fat_loss','rehab'])->nullable();
            $table->enum('status', ['planned','active','completed','aborted'])->default('planned');
            $table->unsignedSmallInteger('total_minutes')->default(0);
            $table->json('summary')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->integer('total_duration')->nullable();
            $table->timestamps();
            $table->unique(['user_id','date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
    }
}; 