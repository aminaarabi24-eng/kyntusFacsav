<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('b2b_batches', function (Blueprint $table) {
            if (!Schema::hasColumn('b2b_batches', 'projet_name')) {
                $table->string('projet_name')->nullable();
            }
            if (!Schema::hasColumn('b2b_batches', 't13_name')) {
                $table->string('t13_name')->nullable();
            }
            if (!Schema::hasColumn('b2b_batches', 'total_facture')) {
                $table->decimal('total_facture', 12, 2)->nullable();
            }
        });

        Schema::table('b2b_lines', function (Blueprint $table) {
            if (!Schema::hasColumn('b2b_lines', 'vt')) {
                $table->boolean('vt')->nullable();
                $table->boolean('projet')->nullable();
                $table->string('t13')->nullable();

                $table->decimal('installation', 10, 2)->default(0);
                $table->decimal('devis', 10, 2)->default(0);
                $table->decimal('materiel', 10, 2)->default(0);
                $table->decimal('support', 10, 2)->default(0);
                $table->decimal('pose_eqpt', 10, 2)->default(0);
                $table->decimal('install_unique', 10, 2)->default(0);
                $table->decimal('racc_ko', 10, 2)->default(0);
                $table->decimal('previsite', 10, 2)->default(0);
                $table->decimal('total', 10, 2)->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('b2b_lines', function (Blueprint $table) {
            $table->dropColumn([
                'vt', 'projet', 't13', 'installation', 'devis', 'materiel', 'support',
                'pose_eqpt', 'install_unique', 'racc_ko', 'previsite', 'total',
            ]);
        });

        Schema::table('b2b_batches', function (Blueprint $table) {
            $table->dropColumn(['projet_name', 't13_name', 'total_facture']);
        });
    }
};