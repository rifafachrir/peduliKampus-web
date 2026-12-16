<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tindak_lanjuts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laporan_id')->constrained('laporan_fasilitas')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // pengelola yang merespons
            $table->enum('status', ['Diproses', 'Selesai', 'Ditolak']);
            $table->text('catatan');                       // catatan tindak lanjut / alasan penolakan
            $table->string('foto_bukti_path')->nullable(); // wajib saat status Selesai
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tindak_lanjuts');
    }
};
