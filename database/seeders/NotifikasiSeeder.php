<?php

namespace Database\Seeders;

use App\Models\LaporanBarang;
use App\Models\Notifikasi;
use Illuminate\Database\Seeder;

class NotifikasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $laporan = LaporanBarang::factory()->create();

        Notifikasi::factory()->hasAttached($laporan->user)->create([
            'judul_notifikasi' => 'Respons baru di Lost & Found',
            'deskripsi_notifikasi' => "Seorang pengguna merespons postingan {$laporan->nama_barang} Anda.",
            'link' => route('detailLostFound', $laporan, absolute: false).'#respons',
            'laporan_barang_id' => $laporan->getKey(),
        ]);
    }
}
