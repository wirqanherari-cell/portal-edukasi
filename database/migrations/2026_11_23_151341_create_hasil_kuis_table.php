<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_kuis', function (Blueprint $table) {
            $table->id('id_hasil');
            $table->foreignId('id_siswa')->nullable();
            $table->foreignId('id_kuis')->index();
            $table->string('nama_peserta');
            $table->decimal('total_nilai', 6, 2)->default(0);
            $table->unsignedInteger('benar_count')->default(0);
            $table->unsignedInteger('salah_count')->default(0);
            $table->string('status')->default('Sedang Mengerjakan');
            $table->timestamp('selesai_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_kuis');
    }
};
