<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id('id_notifikasi');
            $table->string('judul_notifikasi');
            $table->string('jenis_notifikasi');
            $table->text('deskripsi_notifikasi');
            $table->string('link');
            $table->foreignUuid('laporan_barang_id')->nullable()
                ->constrained('laporan_barang', 'id_laporan_barang')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('notifikasi_user', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('notifikasi_id')->constrained('notifikasi', 'id_notifikasi')->cascadeOnDelete();
            $table->boolean('status')->default(false);
            $table->primary(['user_id', 'notifikasi_id']);
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifikasi_user');
        Schema::dropIfExists('notifikasi');
    }
};
