<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('b2b_sav_run_lines', function (Blueprint $table) {
            foreach (['ref' => 100, 'etat' => 60, 'code' => 60, 'regle' => 150, 'date_rv' => 30] as $col => $len) {
                if (! Schema::hasColumn('b2b_sav_run_lines', $col)) {
                    $table->string($col, $len)->nullable();
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('b2b_sav_run_lines', function (Blueprint $table) {
            foreach (['ref', 'etat', 'code', 'regle', 'date_rv'] as $col) {
                if (Schema::hasColumn('b2b_sav_run_lines', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
