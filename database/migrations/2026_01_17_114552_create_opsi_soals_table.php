<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('opsi_soals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('soal_id')
                  ->constrained('soals')
                  ->cascadeOnDelete();
            $table->string('opsi', 1); // A, B, C, D
            $table->text('teks');
            $table->boolean('is_benar')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opsi_soals');
    }
};
