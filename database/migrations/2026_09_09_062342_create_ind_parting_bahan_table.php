<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ind_parting_bahan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ind_bahan_id')->constrained('ind_bahan')->cascadeOnDelete();
            $table->foreignId('ind_supplier_id')->constrained('ind_supplier')->cascadeOnDelete()->nullable();
            $table->foreignId('ind_parting_id')->constrained('ind_parting')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ind_parting_bahan');
    }
};
