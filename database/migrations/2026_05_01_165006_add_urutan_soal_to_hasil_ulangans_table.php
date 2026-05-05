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
        Schema::table('hasil_ulangans', function (Blueprint $table) {
            // Tambah kolom urutan_soal untuk menyimpan urutan soal yang diacak (format JSON)
            $table->json('urutan_soal')->nullable()->after('nilai');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hasil_ulangans', function (Blueprint $table) {
            // Hapus kolom jika rollback
            $table->dropColumn('urutan_soal');
        });
    }
};