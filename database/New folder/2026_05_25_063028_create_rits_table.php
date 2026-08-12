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
        Schema::create('rits', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tanggal_byproduk_id')
                ->constrained('tanggal_byproduks')
                ->onDelete('cascade');

            $table->string('nomor_rit');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rits');
    }
};
