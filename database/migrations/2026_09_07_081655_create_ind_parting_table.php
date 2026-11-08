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
        Schema::create('ind_parting', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tanggal_parting_id')->constrained('ind_tanggal_parting')->cascadeOnDelete();
            $table->string('nama');
            $table->string('prod_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ind_parting');
    }
};
