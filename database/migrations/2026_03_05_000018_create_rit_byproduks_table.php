<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rit_byproduks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rit_id')->constrained('rits')->cascadeOnDelete();
            $table->foreignId('byproduk_id')->constrained('byproduks')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rit_byproduks');
    }
};
