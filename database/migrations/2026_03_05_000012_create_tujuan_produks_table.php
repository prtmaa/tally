<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tujuan_produks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tujuan_id')->constrained('tujuans')->cascadeOnDelete();
            $table->foreignId('produk_id')->constrained('produks')->cascadeOnDelete();
            $table->string('prod_date')->nullable();
            $table->string('note')->nullable();
            $table->decimal('plan', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tujuan_produks');
    }
};
