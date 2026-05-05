<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('hasil_ulangans', function (Blueprint $table) {
            // Tambah kolom status
            $table->enum('status', ['belum', 'berlangsung', 'selesai'])->default('selesai')->after('nilai');
            
            // Tambah kolom waktu
            $table->dateTime('waktu_mulai')->nullable()->after('status');
            $table->dateTime('waktu_selesai')->nullable()->after('waktu_mulai');
            $table->integer('durasi_detik')->nullable()->after('waktu_selesai');
        });
    }

    public function down()
    {
        Schema::table('hasil_ulangans', function (Blueprint $table) {
            $table->dropColumn(['status', 'waktu_mulai', 'waktu_selesai', 'durasi_detik']);
        });
    }
};