<?php

namespace App\Models;

use App\Models\Concerns\TindakLanjutPengelola;
use App\Models\PermintaanPeninjauanUlang;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; 

class LaporanFasilitas extends Model
{
   protected $casts = [
    'selesai_pada' => 'datetime',
    ];
    use TindakLanjutPengelola;

    protected $table = 'laporan_fasilitas';

    protected $fillable = [
        'user_id',
        'kode_laporan',
        'judul',
        'gedung',
        'ruangan',
        'jenis_fasilitas',
        'deskripsi',
        'foto',
        'status',
        'alasan_penolakan',
        'selesai_pada',
    ];

    public function scopeTampil($query)
    {
        return $query->where(function ($q) {
            $q->whereIn('status', ['Menunggu', 'Diproses'])
              ->orWhere(function ($q2) {
                  $q2->whereIn('status', ['Selesai', 'Ditolak'])
                     ->where('selesai_pada', '>=', now()->subDays(30));
              });
        });
    }
    public function permintaanPeninjauanUlang(): HasMany
    {
        return $this->hasMany(PermintaanPeninjauanUlang::class, 'laporan_id')
            ->latest();
    }
}