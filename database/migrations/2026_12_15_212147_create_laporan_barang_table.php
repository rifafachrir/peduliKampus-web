<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_barang', function (Blueprint $table) {
            $table->uuid('id_laporan_barang')->primary();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('nama_barang', 120);
            $table->string('lokasi_barang');
            $table->text('deskripsi_barang');
            $table->string('url_foto_barang')->nullable();
            $table->timestamp('tanggal_lapor_barang')->index();
            $table->string('jenis_barang', 10);
            $table->date('tanggal_kejadian');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_barang');
    }
};
