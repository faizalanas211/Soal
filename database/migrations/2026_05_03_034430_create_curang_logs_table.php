<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('curang_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('ulangan_id');
            $table->string('jenis_kecurangan');
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('ulangan_id')->references('id')->on('ulangans')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curang_logs');
    }
};