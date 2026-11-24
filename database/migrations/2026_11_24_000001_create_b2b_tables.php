<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b2b_batches', function (Blueprint $table) {
            $table->id();
            $table->string('tecno_name')->nullable();
            $table->string('cloture_name')->nullable();
            $table->string('metrage_name')->nullable();
            $table->unsignedInteger('nb_lines')->default(0);
            $table->string('status', 30)->default('metrage');
            $table->timestamps();
        });

        Schema::create('b2b_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('b2b_batch_id')->constrained('b2b_batches')->cascadeOnDelete();
            $table->string('eps', 40);
            $table->string('code_partenaire', 40)->nullable();
            $table->string('ref_partenaire', 60)->nullable();
            $table->string('code_postal', 20)->nullable();
            $table->string('departement', 10)->nullable();
            $table->dateTime('date_rv')->nullable();
            $table->string('etat', 30)->nullable();
            $table->string('pto_installed', 20)->nullable();
            $table->string('cat_racc', 40)->nullable();
            $table->decimal('long_tir', 10, 2)->nullable();
            $table->string('typologie_rdv', 40)->nullable();
            $table->string('code_cloture')->nullable();
            $table->boolean('needs_metrage')->default(false);
            $table->timestamps();

            $table->unique(['b2b_batch_id', 'eps']);
            $table->index(['b2b_batch_id', 'needs_metrage']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b2b_lines');
        Schema::dropIfExists('b2b_batches');
    }
};
