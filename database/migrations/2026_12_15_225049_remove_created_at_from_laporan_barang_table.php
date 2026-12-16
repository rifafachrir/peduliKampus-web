<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_barang', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
            $table->dropColumn('created_at');
        });
    }

    public function down(): void
    {
        Schema::table('laporan_barang', function (Blueprint $table) {
            $table->dateTime('created_at')->nullable();
        });

        DB::table('laporan_barang')->update([
            'created_at' => DB::raw('tanggal_lapor_barang'),
        ]);

        Schema::table('laporan_barang', function (Blueprint $table) {
            $table->dateTime('created_at')->change();
            $table->index('created_at');
        });
    }
};
