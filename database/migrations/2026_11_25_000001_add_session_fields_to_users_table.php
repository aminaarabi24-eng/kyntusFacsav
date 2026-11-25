<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Session actuellement utilisée par ce compte (une seule à la fois)
            $table->string('current_session_id', 100)->nullable()->after('last_login_at');
            // Dernière action détectée sur cette session
            $table->timestamp('last_activity_at')->nullable()->after('current_session_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['current_session_id', 'last_activity_at']);
        });
    }
};