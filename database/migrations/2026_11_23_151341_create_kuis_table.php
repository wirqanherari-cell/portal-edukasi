<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kuis', function (Blueprint $table) {
            $table->id('id_kuis');
            $table->foreignId('id_pengajar')->nullable();
            $table->string('judul_kuis');
            $table->text('deskripsi')->nullable();
            $table->string('kategori')->index();
            $table->string('tingkat')->default('Dasar');
            $table->unsignedInteger('durasi_menit')->default(15);
            $table->string('icon')->default('🧠');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kuis');
    }
};
