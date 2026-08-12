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
        Schema::create('timbangans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tujuan_produk_id')->constrained()->cascadeOnDelete();
            $table->string('seri')->unique();
            $table->integer('pcs')->nullable();
            $table->decimal('berat', 10, 2)->nullable();
            $table->integer('urutan')->nullable();
            $table->integer('rak')->nullable();
            $table->string('warna')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timbangans');
    }
};
