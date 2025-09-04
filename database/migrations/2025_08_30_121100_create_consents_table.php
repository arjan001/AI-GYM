<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('consent_type', 64);
            $table->boolean('consent_given')->default(false);
            $table->timestamp('consent_date')->useCurrent();
            $table->string('consent_version', 32)->nullable();
            $table->text('consent_text')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'consent_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consents');
    }
}; 