<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materi', function (Blueprint $table) {
            $table->id('id_materi');
            $table->foreignId('id_pengajar')->nullable();
            $table->string('judul');
            $table->text('deskripsi');
            $table->string('kategori')->index();
            $table->longText('isi');
            $table->unsignedInteger('durasi_baca')->default(5);
            $table->string('icon')->default('📘');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materi');
    }
};
