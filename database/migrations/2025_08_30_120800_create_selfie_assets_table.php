<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('selfie_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('session_id')->nullable()->constrained('sessions')->nullOnDelete();
            $table->string('selfie_url', 512);
            $table->string('selfie_type', 32);
            $table->timestamp('captured_at')->useCurrent();
            $table->boolean('is_verified')->default(false);
            $table->decimal('verification_score', 3, 2)->nullable();
            $table->timestamps();
            $table->index(['user_id','session_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('selfie_assets');
    }
}; 