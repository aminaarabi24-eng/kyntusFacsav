<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Colonnes d'archivage des factures générées.
     */
    public function up(): void
    {
        Schema::table('factures', function (Blueprint $table) {
            $table->string('mode', 20)->default('kyntus')->after('id');   // kyntus | tisseo | both
            $table->string('file_name');                                  // nom proposé au téléchargement
            $table->string('file_path');                                  // chemin dans storage/app/private
            $table->unsignedBigInteger('file_size')->default(0);          // octets
            $table->unsignedInteger('rows_count')->default(0);            // nombre de lignes facturées
            $table->decimal('total_kyntus', 15, 2)->nullable();           // somme TOTAL (Kyntus)
            $table->decimal('total_tisseo', 15, 2)->nullable();           // somme TOTAL (Tisseo)
            $table->string('source_file')->nullable();                    // fichier GLOBAL importé
            $table->string('sav_file')->nullable();                       // fichier SAV MC importé
            $table->string('third_file')->nullable();                     // fichier PBO importé
            $table->string('username')->nullable();                       // utilisateur connecté

            $table->index('mode');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::table('factures', function (Blueprint $table) {
            $table->dropIndex(['mode']);
            $table->dropIndex(['created_at']);

            $table->dropColumn([
                'mode', 'file_name', 'file_path', 'file_size', 'rows_count',
                'total_kyntus', 'total_tisseo', 'source_file', 'sav_file',
                'third_file', 'username',
            ]);
        });
    }
};