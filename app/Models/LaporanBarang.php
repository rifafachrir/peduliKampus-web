<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\LaporanBarangFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable(['nama_barang', 'lokasi_barang', 'deskripsi_barang', 'tanggal_kejadian'])]
class LaporanBarang extends Model
{
    /** @use HasFactory<LaporanBarangFactory> */
    use HasFactory, HasUuids, Prunable;

    public const CREATED_AT = 'tanggal_lapor_barang';

    public const UPDATED_AT = null;

    public const JEDA_BUMP_JAM = 12;

    public const UMUR_POSTINGAN_HARI = 14;

    protected $table = 'laporan_barang';

    protected $primaryKey = 'id_laporan_barang';

    protected static function booted(): void
    {
        static::creating(function (LaporanBarang $laporanBarang): void {
            $laporanBarang->tanggal_lapor_barang ??= $laporanBarang->freshTimestamp();
            $laporanBarang->bump_date ??= $laporanBarang->tanggal_lapor_barang;
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function respons(): HasMany
    {
        return $this->hasMany(ResponBarang::class, 'laporan_barang_id');
    }

    /** @return Collection<int, User> */
    public function pesertaTag(int $pengirimId, ?ResponBarang $respon = null): Collection
    {
        return User::query()
            ->where(function (Builder $query) use ($respon): void {
                $query->where('id', $this->user_id)
                    ->orWhereIn('id', $this->respons()->select('user_id'));

                if ($respon !== null) {
                    $query->orWhereIn('id', $respon->penggunaDitag()->select('users.id'));
                }
            })
            ->where('id', '!=', $pengirimId)
            ->orderBy('name')
            ->orderBy('id')
            ->get(['id', 'name']);
    }

    public function waktuBumpBerikutnya(): CarbonImmutable
    {
        return $this->bump_date->addHours(self::JEDA_BUMP_JAM);
    }

    public function waktuKedaluwarsa(): CarbonImmutable
    {
        return $this->bump_date->addDays(self::UMUR_POSTINGAN_HARI);
    }

    /** @return Builder<static> */
    public function prunable(): Builder
    {
        return $this->newQuery()->where('bump_date', '<=', now()->subDays(self::UMUR_POSTINGAN_HARI));
    }

    public function prune(): bool
    {
        return $this->hapusLaporan($this->prunable());
    }

    public function hapusDenganFoto(): bool
    {
        return $this->hapusLaporan($this->newQuery());
    }

    /** @param Builder<static> $query */
    private function hapusLaporan(Builder $query): bool
    {
        $laporanBarang = $this->getConnection()->transaction(function () use ($query): ?self {
            $laporan = $query->lockForUpdate()->find($this->getKey());

            return $laporan?->delete() ? $laporan : null;
        });

        if ($laporanBarang === null) {
            return false;
        }

        self::hapusFoto($laporanBarang->url_foto_barang);

        return true;
    }

    public static function hapusFoto(?string $foto): void
    {
        if ($foto !== null) {
            rescue(fn () => Storage::disk('foto_laporan_barang')->delete($foto));
        }
    }

    protected function casts(): array
    {
        return [
            'bump_date' => 'immutable_datetime',
            'tanggal_lapor_barang' => 'datetime',
            'tanggal_kejadian' => 'date',
        ];
    }
}
