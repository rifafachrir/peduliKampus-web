<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Laporan extends Model
{
    use HasFactory;

    // Sesuaikan jika nama tabel di proyek temanmu berbeda
    protected $table = 'laporans';

    protected $guarded = [];

    protected $casts = [
        'batas_waktu'  => 'datetime',
        'ditutup_pada' => 'datetime',
    ];

    public const STATUS_LABEL = [
        'menunggu' => 'Menunggu',
        'diproses' => 'Diproses',
        'selesai'  => 'Selesai',
        'ditolak'  => 'Ditolak',
    ];

    public function tindakLanjuts(): HasMany
    {
        return $this->hasMany(TindakLanjut::class)->latest();
    }

    /* ---------- Scope ---------- */

    public function scopeAktif(Builder $q): Builder
    {
        return $q->whereIn('status', ['menunggu', 'diproses']);
    }

    // Aktif dan batas 7 harinya jatuh dalam 24 jam ke depan
    public function scopeMendekatiBatas(Builder $q): Builder
    {
        return $q->aktif()->whereBetween('batas_waktu', [now(), now()->addDay()]);
    }

    public function scopeCari(Builder $q, ?string $kata): Builder
    {
        if (! $kata) {
            return $q;
        }

        return $q->where(function ($w) use ($kata) {
            $w->where('kode_tiket', 'like', "%{$kata}%")
              ->orWhere('judul', 'like', "%{$kata}%")
              ->orWhere('lokasi', 'like', "%{$kata}%")
              ->orWhere('nama_pelapor', 'like', "%{$kata}%");
        });
    }

    /* ---------- Helper tampilan ---------- */

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABEL[$this->status] ?? $this->status;
    }

    public function getSudahDitutupAttribute(): bool
    {
        return in_array($this->status, ['selesai', 'ditolak'], true);
    }

    // "1 hari lagi" / "5 jam lagi" / "Terlambat" / "Terpenuhi" / "Ditutup"
    public function getSisaBatasLabelAttribute(): string
    {
        if ($this->status === 'selesai') return 'Terpenuhi';
        if ($this->status === 'ditolak') return 'Ditutup';
        if ($this->batas_waktu->isPast()) return 'Terlambat';

        $jam = now()->diffInHours($this->batas_waktu);

        return $jam < 24 ? max($jam, 1) . ' jam lagi' : (int) ceil($jam / 24) . ' hari lagi';
    }

    public function getSisaBatasKritisAttribute(): bool
    {
        return ! $this->sudah_ditutup && $this->batas_waktu->lte(now()->addDay());
    }
}
