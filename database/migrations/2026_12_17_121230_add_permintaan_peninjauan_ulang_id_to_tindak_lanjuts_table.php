
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tindak_lanjuts', function (Blueprint $table) {
            $table->foreignId('permintaan_peninjauan_ulang_id')
                ->nullable()
                ->constrained('permintaan_peninjauan_ulang')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tindak_lanjuts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('permintaan_peninjauan_ulang_id');
        });
    }
};
