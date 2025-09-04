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
        Schema::table('sessions', function (Blueprint $table) {
            $table->timestamp('started_at')->nullable()->after('status');
            $table->timestamp('completed_at')->nullable()->after('started_at');
            $table->integer('total_duration')->nullable()->after('completed_at');
        });
        
        Schema::table('session_steps', function (Blueprint $table) {
            $table->string('status')->default('pending')->after('order_index');
            $table->integer('current_set')->default(1)->after('status');
            $table->integer('sets_completed')->default(0)->after('current_set');
            $table->timestamp('started_at')->nullable()->after('sets_completed');
            $table->timestamp('completed_at')->nullable()->after('started_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sessions', function (Blueprint $table) {
            $table->dropColumn(['started_at', 'completed_at', 'total_duration']);
        });
        
        Schema::table('session_steps', function (Blueprint $table) {
            $table->dropColumn(['status', 'current_set', 'sets_completed', 'started_at', 'completed_at']);
        });
    }
}; 