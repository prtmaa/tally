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
        Schema::create('ind_timbangan_parting_hasil', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parting_hasil_id')->constrained('ind_parting_hasil')->cascadeOnDelete();
            $table->integer('pcs')->nullable();
            $table->decimal('berat', 10, 2)->nullable();
            $table->decimal('bumbu', 10, 2)->nullable();
            $table->decimal('air', 10, 2)->nullable();
            $table->integer('urutan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ind_timbangan_parting_hasil_');
    }
};
