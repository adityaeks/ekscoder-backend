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
        Schema::table('e_modul_chat_logs', function (Blueprint $table) {
            $table->string('session_token', 100)->nullable()->after('e_modul_id');
            $table->index(['e_modul_id', 'session_token']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('e_modul_chat_logs', function (Blueprint $table) {
            $table->dropIndex(['e_modul_id', 'session_token']);
            $table->dropColumn('session_token');
        });
    }
};
