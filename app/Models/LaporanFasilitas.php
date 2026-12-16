<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanFasilitas extends Model
{
    use HasFactory;
    protected $casts = [
    'selesai_pada' => 'datetime',
    ];
    protected $table = 'laporan_fasilitas';

    protected $fillable = [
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
    use \App\Models\Concerns\TindakLanjutPengelola;
//     public function tindakLanjuts(): HasMany
//     {
//         return $this->hasMany(
//             TindakLanjut::class,
//             'laporan_id'
//         );
//     }
// }
}