<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('b2b_batches', 'societe')) {
            Schema::table('b2b_batches', function (Blueprint $table) {
                $table->string('societe', 20)->default('kyntus')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('b2b_batches', 'societe')) {
            Schema::table('b2b_batches', function (Blueprint $table) {
                $table->dropColumn('societe');
            });
        }
    }
};
