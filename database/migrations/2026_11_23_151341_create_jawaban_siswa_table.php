<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jawaban_siswa', function (Blueprint $table) {
            $table->id('id_jawaban');
            $table->foreignId('id_hasil')->index();
            $table->foreignId('id_siswa')->nullable();
            $table->foreignId('id_soal');
            $table->foreignId('id_opsi')->nullable();
            $table->text('jawaban_open')->nullable();
            $table->boolean('is_benar')->default(false);
            $table->decimal('skor_didapat', 6, 2)->nullable();
            $table->text('catatan_pengajar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jawaban_siswa');
    }
};
