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
        Schema::table('jawabans', function (Blueprint $table) {
            // Tambah kolom nilai_uraian (NULL sebelum dikoreksi)
            $table->integer('nilai_uraian')->nullable()->after('jawaban');
            
            // Tambah kolom is_koreksi (flag sudah dikoreksi atau belum)
            $table->boolean('is_koreksi')->default(false)->after('nilai_uraian');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jawabans', function (Blueprint $table) {
            // Hapus kolom jika rollback
            $table->dropColumn(['nilai_uraian', 'is_koreksi']);
        });
    }
};