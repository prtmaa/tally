<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tanggal_kirimans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('jenis')->nullable();
            $table->string('tipe', 45);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tanggal_kirimans');
    }
};
