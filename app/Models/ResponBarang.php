<?php

namespace App\Models;

use Database\Factories\ResponBarangFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['respons_barang'])]
class ResponBarang extends Model
{
    /** @use HasFactory<ResponBarangFactory> */
    use HasFactory, HasUuids;

    public $timestamps = false;

    protected $table = 'respon_barang';

    protected $primaryKey = 'id_respons_barang';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function laporanBarang(): BelongsTo
    {
        return $this->belongsTo(LaporanBarang::class, 'laporan_barang_id');
    }

    public function penggunaDitag(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'respon_barang_user', 'respon_barang_id', 'user_id');
    }

    protected function casts(): array
    {
        return ['tanggal_respons' => 'date'];
    }
}
