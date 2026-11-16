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
        Schema::table('ind_timbangan_parting_hasil', function (Blueprint $table) {
            $table->string('warna', 20)->nullable()->after('air');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ind_timbangan_parting_hasil', function (Blueprint $table) {
            $table->string('warna', 20)->nullable()->after('air');
        });
    }
};
