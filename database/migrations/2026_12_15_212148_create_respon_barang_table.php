<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('respon_barang', function (Blueprint $table) {
            $table->uuid('id_respons_barang')->primary();
            $table->foreignUuid('laporan_barang_id')->constrained('laporan_barang', 'id_laporan_barang')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('respons_barang');
            $table->string('nama_barang', 120);
            $table->date('tanggal_respons');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('respon_barang');
    }
};
