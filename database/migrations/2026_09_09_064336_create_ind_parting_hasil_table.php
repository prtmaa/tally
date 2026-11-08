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
        Schema::create('ind_parting_hasil', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ind_hasil_id')->constrained('ind_hasil')->cascadeOnDelete();
            $table->foreignId('ind_parting_id')->constrained('ind_parting')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ind_parting_hasil');
    }
};
