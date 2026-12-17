<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermintaanPeninjauanUlang extends Model
{
    protected $table = 'permintaan_peninjauan_ulang';

    protected $guarded = [];

    protected $casts = [
        'pengingat_terkirim_at' => 'datetime',
    ];

   
    public function laporan(): BelongsTo
    {
        return $this->belongsTo(LaporanFasilitas::class, 'laporan_id');
    }

    // Pelapor yang mengajukan
    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tindakLanjuts(): HasMany
    {
        return $this->hasMany(TindakLanjut::class, 'permintaan_peninjauan_ulang_id');
    }
}
