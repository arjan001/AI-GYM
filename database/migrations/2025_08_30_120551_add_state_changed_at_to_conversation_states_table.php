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
        Schema::table('conversation_states', function (Blueprint $table) {
            $table->timestamp('state_changed_at')->useCurrent()->after('context');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('conversation_states', function (Blueprint $table) {
            $table->dropColumn('state_changed_at');
        });
    }
};
