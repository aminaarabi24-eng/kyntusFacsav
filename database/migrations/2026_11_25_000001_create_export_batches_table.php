<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('export_batches', function (Blueprint $table) {
            $table->id();
            $table->string('type', 10)->index(); // RACC, SAV, PRESTA
            $table->string('original_filename');
            $table->string('stored_path')->nullable();
            $table->unsignedBigInteger('row_count')->default(0);
            $table->decimal('total', 18, 2)->default(0);
            $table->decimal('total_brut', 18, 2)->default(0);
            $table->unsignedBigInteger('imported_by')->nullable();
            $table->timestamps();
            $table->index(['type', 'created_at']);
        });

        Schema::create('export_rows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('export_batch_id')->constrained('export_batches')->cascadeOnDelete();
            $table->unsignedBigInteger('row_number');
            $table->longText('data'); // Toutes les colonnes, y compris les colonnes dupliquées
            $table->timestamps();
            $table->index(['export_batch_id', 'row_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('export_rows');
        Schema::dropIfExists('export_batches');
    }
};
