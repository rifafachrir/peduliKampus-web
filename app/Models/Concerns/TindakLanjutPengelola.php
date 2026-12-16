<?php

namespace App\Models\Concerns;

use App\Models\TindakLanjut;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Tambahkan ke model LaporanFasilitas milik teman:
 *     use \App\Models\Concerns\TindakLanjutPengelola;
 * Isinya hanya relasi, scope, dan helper tampilan untuk sisi pengelola.
 */
trait TindakLanjutPengelola
{
    
    public function tindakLanjuts(): HasMany
    {
    return $this->hasMany(TindakLanjut::class, 'laporan_id')->latest();
    }

    // Hanya terpakai jika tabel teman punya kolom user_id
    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /* ---------- Scope ---------- */

    public function scopeAktif(Builder $q): Builder
    {
        return $q->whereIn('status', ['Menunggu', 'Diproses']);
    }

    // Batas 7 hari (created_at + 7 hari) jatuh dalam 24 jam ke depan
    public function scopeMendekatiBatas(Builder $q): Builder
    {
        return $q->aktif()->whereBetween('created_at', [now()->subDays(7), now()->subDays(6)]);
    }

    public function scopeCari(Builder $q, ?string $kata): Builder
    {
        if (! $kata) {
            return $q;
        }

        return $q->where(function ($w) use ($kata) {
            $w->where('kode_laporan', 'like', "%{$kata}%")
              ->orWhere('judul', 'like', "%{$kata}%")
              ->orWhere('gedung', 'like', "%{$kata}%")
              ->orWhere('ruangan', 'like', "%{$kata}%")
              ->orWhere('jenis_fasilitas', 'like', "%{$kata}%")
              ->orWhere('deskripsi', 'like', "%{$kata}%");
        });
    }

    /* ---------- Helper tampilan ---------- */

    public function getBatasWaktuAttribute()
    {
        return $this->created_at->copy()->addDays(7);
    }

    public function getLokasiLengkapAttribute(): string
    {
        return trim("{$this->gedung}, {$this->ruangan}", ', ');
    }

    public function getNamaPelaporAttribute(): ?string
    {
        return $this->user_id ? $this->pelapor?->name : null;
    }

    public function getSudahDitutupAttribute(): bool
    {
        return in_array($this->status, ['Selesai', 'Ditolak'], true);
    }

    // "1 hari lagi" / "5 jam lagi" / "Terlambat" / "Terpenuhi" / "Ditutup"
    public function getSisaBatasLabelAttribute(): string
    {
        if ($this->status === 'Selesai') return 'Terpenuhi';
        if ($this->status === 'Ditolak') return 'Ditutup';
        if ($this->batas_waktu->isPast()) return 'Terlambat';

        $jam = (int) floor(now()->diffInHours($this->batas_waktu, false));

        return $jam < 24 ? max($jam, 1) . ' jam lagi' : (int) ceil($jam / 24) . ' hari lagi';
    }

    public function getSisaBatasKritisAttribute(): bool
    {
        return ! $this->sudah_ditutup && $this->batas_waktu->lte(now()->addDay());
    }

}
