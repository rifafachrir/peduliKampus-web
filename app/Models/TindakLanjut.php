<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TindakLanjut extends Model
{
    protected $guarded = [];

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(LaporanFasilitas::class, 'laporan_id');
    }

    public function pengelola(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function permintaanPeninjauanUlang(): BelongsTo
    {
        return $this->belongsTo(
            PermintaanPeninjauanUlang::class,
            'permintaan_peninjauan_ulang_id'
        );
    }
}
