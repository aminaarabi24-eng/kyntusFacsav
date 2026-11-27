<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facture_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->longText('value');               // JSON
            $table->string('updated_by', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('facture_setting_logs', function (Blueprint $table) {
            $table->id();
            $table->string('setting_key', 100);
            $table->longText('old_value')->nullable();
            $table->longText('new_value')->nullable();
            $table->string('changed_by', 100)->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facture_setting_logs');
        Schema::dropIfExists('facture_settings');
    }
};
