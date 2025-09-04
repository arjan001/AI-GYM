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
        Schema::create('plan_templates', function (Blueprint $table) {
            $table->id();
            $table->enum('goal', ['strength','mobility','fat_loss','rehab'])->index();
            $table->string('name', 120);
            $table->json('entry_rule')->nullable(); // example activity bands or tags
            $table->json('blocks')->nullable(); // optional template blocks
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plan_templates');
    }
};
