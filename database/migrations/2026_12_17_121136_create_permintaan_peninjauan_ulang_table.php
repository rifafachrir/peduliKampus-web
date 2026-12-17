
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permintaan_peninjauan_ulang', function (Blueprint $table) {
            $table->id();

            $table->foreignId('laporan_id')
                ->constrained('laporan_fasilitas')
                ->cascadeOnDelete();

            // Pelapor yang mengajukan peninjauan ulang
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('alasan');

            $table->string('foto_bukti_path')->nullable();

            // Status permintaan peninjauan ulang
            $table->string('status')->default('Menunggu');

            // Waktu pengingat 7 hari dikirim
            $table->timestamp('pengingat_terkirim_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permintaan_peninjauan_ulang');
    }
};
