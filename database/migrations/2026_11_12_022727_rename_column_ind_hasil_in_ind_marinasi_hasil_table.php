<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
    {
        if (Schema::hasColumn('ind_marinasi_hasil', 'ind_hasil_id')) {
            Schema::table('ind_marinasi_hasil', function (Blueprint $table) {
                $table->dropForeign(['ind_hasil_id']);
                $table->renameColumn('ind_hasil_id', 'ind_item_marinasi_id');
            });
        }

        $fkAda = collect(DB::select(
            "SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS
            WHERE TABLE_SCHEMA = DATABASE()
            AND TABLE_NAME = 'ind_marinasi_hasil'
            AND CONSTRAINT_TYPE = 'FOREIGN KEY'
            AND CONSTRAINT_NAME = 'ind_marinasi_hasil_ind_item_marinasi_id_foreign'"
        ))->isNotEmpty();

        if (! $fkAda) {
            Schema::table('ind_marinasi_hasil', function (Blueprint $table) {
                $table->foreign('ind_item_marinasi_id')
                    ->references('id')
                    ->on('ind_item_marinasi')
                    ->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::table('ind_marinasi_hasil', function (Blueprint $table) {
            $table->dropForeign(['ind_item_marinasi_id']);
            $table->renameColumn('ind_item_marinasi_id', 'ind_hasil_id');
        });
    }
};
