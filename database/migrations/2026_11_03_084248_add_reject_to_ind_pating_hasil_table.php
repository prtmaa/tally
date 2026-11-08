<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('ind_parting_hasil', function (Blueprint $table) {
            $table->boolean('is_reject')->default(false)->after('ind_hasil_id');
        });
    }

    public function down()
    {
        Schema::table('ind_parting_hasil', function (Blueprint $table) {
            $table->dropColumn('is_reject');
        });
    }
};
