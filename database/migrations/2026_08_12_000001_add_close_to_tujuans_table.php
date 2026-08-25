<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tujuans', function (Blueprint $table) {
            $table->boolean('close')->default(false)->after('nama_tujuan');
        });
    }

    public function down(): void
    {
        Schema::table('tujuans', function (Blueprint $table) {
            $table->dropColumn('close');
        });
    }
};
