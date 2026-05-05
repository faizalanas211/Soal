<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('siswas', function (Blueprint $table) {
            // Cek apakah kolom kelas_id sudah ada, jika belum tambahkan
            if (!Schema::hasColumn('siswas', 'kelas_id')) {
                $table->unsignedBigInteger('kelas_id')->nullable()->after('kelas');
            }
            
            // Cek apakah foreign key sudah ada, jika belum tambahkan
            $table->foreign('kelas_id')
                  ->references('id')
                  ->on('kelas')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('siswas', function (Blueprint $table) {
            $table->dropForeign(['kelas_id']);
            $table->dropColumn('kelas_id');
        });
    }
};