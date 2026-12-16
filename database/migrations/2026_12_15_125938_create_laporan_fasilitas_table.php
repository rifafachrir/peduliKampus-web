<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_fasilitas', function (Blueprint $table) {
            $table->id();
            $table->string('kode_laporan')->unique();
            $table->string('judul');
            $table->string('gedung');
            $table->string('ruangan');
            $table->string('jenis_fasilitas');
            $table->string('kategori_keluhan');
            $table->text('deskripsi');
            $table->string('foto')->nullable();
            $table->enum('status', ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'])->default('Menunggu');
            $table->text('alasan_penolakan')->nullable();
            $table->timestamp('selesai_pada')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_fasilitas');
    }
};
