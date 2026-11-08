<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ind_marinasi_hasil', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ind_parting_id')->constrained('ind_parting')->cascadeOnDelete();
            $table->foreignId('ind_hasil_id')->constrained('ind_hasil')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('ind_timbangan_marinasi_hasil', function (Blueprint $table) {
            $table->id();
            $table->foreignId('marinasi_hasil_id')->constrained('ind_marinasi_hasil')->cascadeOnDelete();
            $table->integer('pcs')->nullable();
            $table->decimal('berat', 10, 2)->nullable();
            $table->integer('urutan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ind_timbangan_marinasi_hasil');
        Schema::dropIfExists('ind_marinasi_hasil');
    }
};
