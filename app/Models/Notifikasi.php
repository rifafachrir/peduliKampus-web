<?php

namespace App\Models;

use Database\Factories\NotifikasiFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['judul_notifikasi', 'jenis_notifikasi', 'deskripsi_notifikasi', 'link', 'laporan_barang_id'])]
class Notifikasi extends Model
{
    /** @use HasFactory<NotifikasiFactory> */
    use HasFactory;

    public const JENIS_LOST_FOUND = 'Lost & Found';

    public const JENIS_LAPORAN_FASILITAS = 'Laporan Fasilitas';

    protected $table = 'notifikasi';

    protected $primaryKey = 'id_notifikasi';

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'notifikasi_user', 'notifikasi_id', 'user_id')->withPivot('status');
    }
}
