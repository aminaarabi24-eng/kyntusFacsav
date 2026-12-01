<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b2b_sav_batches', function (Blueprint $table) {
            $table->id();
            $table->string('intervention_name');
            $table->string('validation_name');
            $table->string('file_name');
            $table->string('file_path');
            $table->unsignedInteger('lignes')->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b2b_sav_batches');
    }
};