<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('export_batches', function (Blueprint $table) {
            $table->decimal('materiel', 15, 2)->nullable();           // somme colonne MATERIEL du fichier
            $table->decimal('cq', 8, 2)->default(100);                // CQ en % (saisie manuelle)
            $table->decimal('mt_facture', 15, 2)->nullable();         // MT facturé (saisie manuelle)
        });
    }

    public function down(): void
    {
        Schema::table('export_batches', function (Blueprint $table) {
            $table->dropColumn(['materiel', 'cq', 'mt_facture']);
        });
    }
};
