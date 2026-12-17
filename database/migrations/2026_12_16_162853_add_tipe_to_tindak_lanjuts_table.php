<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tindak_lanjuts', function (Blueprint $table) {
            if (!Schema::hasColumn('tindak_lanjuts', 'tipe')) {
                $table->string('tipe')->default('pengelola');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tindak_lanjuts', function (Blueprint $table) {
            if (Schema::hasColumn('tindak_lanjuts', 'tipe')) {
                $table->dropColumn('tipe');
            }
        });
    }
};