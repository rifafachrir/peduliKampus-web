<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_fasilitas', function (Blueprint $table) {
            $table->dropColumn('kategori_keluhan');
        });
    }

    public function down(): void
    {
        Schema::table('laporan_fasilitas', function (Blueprint $table) {
            $table->string('kategori_keluhan')->nullable();
        });
    }
};