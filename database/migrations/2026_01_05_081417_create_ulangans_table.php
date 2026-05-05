<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ulangans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mapel_id')
                ->constrained('mapels')
                ->cascadeOnDelete();

            $table->string('judul');
            $table->enum('jenis', ['pg', 'uraian', 'campuran']);
            $table->integer('durasi'); // menit

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulangans');
    }
};
