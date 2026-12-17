<?php

namespace App\Console\Commands;

use App\Models\LaporanFasilitas;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class KirimNotifikasiLaporanTerlambat extends Command
{
    protected $signature = 'laporan:kirim-notifikasi-terlambat';

    protected $description = 'Mengirim notifikasi untuk laporan fasilitas yang terlambat mendapat respons awal';

    public function handle(): int
    {
        $pengelolaIds = User::where('role', 'pengelola')
            ->pluck('id');

        if ($pengelolaIds->isEmpty()) {
            $this->warn('Tidak ada akun Pengelola.');
            return self::SUCCESS;
        }

        $laporans = LaporanFasilitas::query()
            ->where('status', 'Menunggu')
            ->where('created_at', '<=', now()->subDays(7))
            ->whereDoesntHave('tindakLanjuts', function ($query) {
                $query->where('tipe', 'pengelola');
            })
            ->get();

        foreach ($laporans as $laporan) {
            DB::transaction(function () use ($laporan, $pengelolaIds) {
                $link = route('pengelola.laporan.show', $laporan, absolute: false);

                $sudahAda = Notifikasi::where(
                    'jenis_notifikasi',
                    'Laporan Terlambat'
                )->where('link', $link)->exists();

                if ($sudahAda) {
                    return;
                }

                $notifikasi = Notifikasi::create([
                    'judul_notifikasi' => 'Laporan fasilitas terlambat',
                    'jenis_notifikasi' => 'Laporan Terlambat',
                    'deskripsi_notifikasi' => "Laporan {$laporan->kode_laporan} - {$laporan->judul} sudah lebih dari 7 hari dan belum mendapat respons awal.",
                    'link' => $link,
                    'laporan_barang_id' => null,
                ]);

                $notifikasi->users()->attach(
                    $pengelolaIds->mapWithKeys(fn ($id) => [
                        $id => ['status' => false],
                    ])->all()
                );
            });
        }

        $this->info("Pemeriksaan selesai. {$laporans->count()} laporan memenuhi kriteria.");

        return self::SUCCESS;
    }
}