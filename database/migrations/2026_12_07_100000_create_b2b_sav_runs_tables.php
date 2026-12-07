<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Un « passage » = une génération de facture B2B SAV (une par jour).
        Schema::create('b2b_sav_runs', function (Blueprint $table) {
            $table->id();
            $table->string('month', 7)->index();            // AAAA-MM de facturation
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('intervention_name')->nullable();
            $table->string('validation_name')->nullable();

            $table->unsignedInteger('nb_lie')->default(0);
            $table->unsignedInteger('nb_wsf')->default(0);
            $table->unsignedInteger('nb_autres')->default(0);
            $table->decimal('total_lie', 15, 2)->default(0);
            $table->decimal('total_wsf', 15, 2)->default(0);
            $table->decimal('total_autres', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);       // total brut du fichier du jour

            // Nouvelles lignes (pas déjà facturées plus tôt dans le mois) / doublons ignorés
            $table->unsignedInteger('nb_new')->default(0);
            $table->decimal('total_new', 15, 2)->default(0);
            $table->unsignedInteger('nb_dup')->default(0);
            $table->decimal('total_dup', 15, 2)->default(0);

            $table->string('data_path')->nullable();           // lignes complètes (json.gz) pour l'export
            $table->timestamps();
        });

        Schema::create('b2b_sav_run_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('run_id')->constrained('b2b_sav_runs')->cascadeOnDelete();
            $table->string('sheet', 10);                       // lie | wsf | autres
            $table->string('code_inter', 100)->nullable()->index();
            $table->decimal('total', 15, 2)->default(0);
            $table->boolean('counted')->default(true);          // false = déjà facturée un jour précédent du mois
            $table->index(['run_id', 'counted']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b2b_sav_run_lines');
        Schema::dropIfExists('b2b_sav_runs');
    }
};
