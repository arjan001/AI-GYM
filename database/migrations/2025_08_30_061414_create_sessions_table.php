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
        Schema::create('sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('date')->index();
            $table->enum('goal', ['strength','mobility','fat_loss','rehab'])->nullable();
            $table->enum('status', ['planned','active','completed','aborted'])->default('planned');
            $table->unsignedSmallInteger('total_minutes')->default(0);
            $table->json('summary')->nullable();
            $table->timestamps();

            $table->unique(['user_id','date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
    }
};
