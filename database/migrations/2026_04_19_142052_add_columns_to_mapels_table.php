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
    Schema::table('mapels', function (Blueprint $table) {
        $table->string('kelompok_mapel')->after('nama_mapel');
        $table->string('pengampu')->after('kelompok_mapel');
        // Jika kolom 'kelas' mau dihapus, tambahkan baris di bawah:
        // $table->dropColumn('kelas'); 
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mapels', function (Blueprint $table) {
            //
        });
    }
};
