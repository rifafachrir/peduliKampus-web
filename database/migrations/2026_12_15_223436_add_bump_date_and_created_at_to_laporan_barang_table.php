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
            $table->dateTime('created_at')->nullable();
            $table->dateTime('bump_date')->nullable();
        });

        DB::table('laporan_barang')->update([
            'created_at' => DB::raw('tanggal_lapor_barang'),
            'bump_date' => DB::raw('tanggal_lapor_barang'),
            'tanggal_lapor_barang' => DB::raw('tanggal_lapor_barang'),
        ]);

        Schema::table('laporan_barang', function (Blueprint $table) {
            $table->timestamp('tanggal_lapor_barang')->useCurrent()->change();
            $table->dateTime('created_at')->change();
            $table->dateTime('bump_date')->change();
            $table->index('created_at');
            $table->index('bump_date');
            $table->dropColumn('jenis_barang');
        });
    }

    public function down(): void
    {
        Schema::table('laporan_barang', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
            $table->dropIndex(['bump_date']);
            $table->dropColumn(['created_at', 'bump_date']);
            $table->string('jenis_barang', 10)->default('Hilang');
        });
    }
};
