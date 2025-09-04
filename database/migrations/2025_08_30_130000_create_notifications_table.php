<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('type'); // session_reminder, feedback_request, welcome, achievement, etc.
            $table->string('title');
            $table->text('message');
            $table->json('data')->nullable(); // Additional data for the notification
            $table->timestamp('read_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->string('delivery_status')->default('pending'); // pending, sent, failed, delivered, read
            $table->string('channel')->default('whatsapp'); // whatsapp, email, in_app
            $table->timestamps();
            
            $table->index(['user_id', 'delivery_status']);
            $table->index(['type', 'delivery_status']);
            $table->index('read_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('notifications');
    }
}; 