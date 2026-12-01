<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('export_batches', 'societe')) {
            Schema::table('export_batches', function (Blueprint $table) {
                // Les exports existants sont rattachés à Kyntus
                $table->string('societe', 20)->default('kyntus')->after('type')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('export_batches', 'societe')) {
            Schema::table('export_batches', function (Blueprint $table) {
                $table->dropColumn('societe');
            });
        }
    }
};