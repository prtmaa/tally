<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ind_parting', function (Blueprint $table) {
            $table->boolean('klorin')->default(false)->after('prod_date');
        });
    }

    public function down(): void
    {
        Schema::table('ind_parting', function (Blueprint $table) {
            $table->dropColumn('klorin');
        });
    }
};
