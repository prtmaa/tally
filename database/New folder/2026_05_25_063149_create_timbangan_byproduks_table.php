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
        Schema::create('timbangan_byproduks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('rit_byproduk_id')
                ->constrained('rit_byproduks')
                ->onDelete('cascade');

            $table->integer('pcs')->nullable();

            $table->decimal('berat', 10, 2)->nullable();

            $table->integer('urutan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timbangan_byproduks');
    }
};
