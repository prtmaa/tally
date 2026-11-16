<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('ind_parting_bahan', function (Blueprint $table) {
        $table->string('keterangan')->nullable()->after('ind_bahan_id');
    });

    // Salin nama supplier lama ke keterangan supaya data lama tidak hilang
    DB::statement("
        UPDATE ind_parting_bahan pb
        JOIN ind_supplier s ON s.id = pb.ind_supplier_id
        SET pb.keterangan = s.nama_supplier
    ");

    Schema::table('ind_parting_bahan', function (Blueprint $table) {
        $table->dropForeign(['ind_supplier_id']); // hapus baris ini kalau tidak ada FK
        $table->dropColumn('ind_supplier_id');
    });
}

public function down(): void
{
    Schema::table('ind_parting_bahan', function (Blueprint $table) {
        $table->unsignedBigInteger('ind_supplier_id')->nullable()->after('ind_bahan_id');
        $table->dropColumn('keterangan');
    });
}
};
