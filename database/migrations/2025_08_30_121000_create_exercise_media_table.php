<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercise_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exercise_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['image','video']);
            $table->string('url', 512);
            $table->string('filename', 255);
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('size_bytes');
            $table->unsignedSmallInteger('duration_sec')->nullable();
            $table->timestamps();
            $table->index(['exercise_id','type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercise_media');
    }
}; 