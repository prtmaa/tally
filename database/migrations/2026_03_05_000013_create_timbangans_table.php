<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('timbangans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tujuan_produk_id')->constrained('tujuan_produks')->cascadeOnDelete();
            $table->string('seri')->unique();
            $table->integer('pcs')->nullable();
            $table->decimal('berat', 10, 2)->nullable();
            $table->integer('urutan')->nullable();
            $table->string('warna', 45)->nullable();
            $table->integer('rak')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timbangans');
    }
};
