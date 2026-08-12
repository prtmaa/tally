<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('timbangan_bahans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tanggal_bahan_id')->constrained('tanggal_bahans')->cascadeOnDelete();
            $table->foreignId('bahan_id')->constrained('bahans')->cascadeOnDelete();
            $table->integer('pcs')->nullable();
            $table->decimal('berat', 10, 2)->nullable();
            $table->integer('urutan')->nullable();
            $table->timestamps();
            // Tidak ada foreign key constraint pada bahan2_id di database asal.
            $table->unsignedBigInteger('bahan2_id')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timbangan_bahans');
    }
};
