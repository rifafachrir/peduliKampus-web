<?php

namespace App\Http\Controllers;

use App\Models\LaporanBarang;
use App\Models\Notifikasi;
use App\Models\ResponBarang;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ResponBarangController extends Controller
{
    public function store(Request $request, LaporanBarang $laporanBarang): RedirectResponse
    {
        $pengirim = $request->user();
        $respons = $laporanBarang->respons()->make($this->validasi($request));
        $respons->user()->associate($pengirim);
        $respons->nama_barang = $laporanBarang->nama_barang;
        $respons->tanggal_respons = today();

        $laporanBarang->getConnection()->transaction(function () use ($laporanBarang, $pengirim, $respons): void {
            $respons->save();

            if ($pengirim->id !== $laporanBarang->user_id) {
                $notifikasi = Notifikasi::create([
                    'judul_notifikasi' => 'Respons baru di Lost & Found',
                    'jenis_notifikasi' => Notifikasi::JENIS_LOST_FOUND,
                    'deskripsi_notifikasi' => "{$pengirim->name} merespons postingan {$laporanBarang->nama_barang} Anda.",
                    'link' => route('detailLostFound', $laporanBarang, absolute: false).'#respons',
                    'laporan_barang_id' => $laporanBarang->getKey(),
                ]);

                $notifikasi->users()->attach($laporanBarang->user_id);
            }
        });

        return to_route('detailLostFound', $laporanBarang)->withFragment('respons')
            ->with('status', 'Respons berhasil dikirim.');
    }

    public function edit(LaporanBarang $laporanBarang, ResponBarang $respon): View
    {
        Gate::authorize('update', $respon);

        return view('pages.edit-respon-barang', compact('laporanBarang', 'respon'));
    }

    public function update(Request $request, LaporanBarang $laporanBarang, ResponBarang $respon): RedirectResponse
    {
        Gate::authorize('update', $respon);
        $respon->update($this->validasi($request));

        return to_route('detailLostFound', $laporanBarang)->withFragment('respons')
            ->with('status', 'Respons berhasil diperbarui.');
    }

    public function destroy(LaporanBarang $laporanBarang, ResponBarang $respon): RedirectResponse
    {
        Gate::authorize('delete', $respon);
        $respon->delete();

        return to_route('detailLostFound', $laporanBarang)->withFragment('respons')
            ->with('status', 'Respons berhasil dihapus.');
    }

    /** @return array{respons_barang: string} */
    private function validasi(Request $request): array
    {
        return $request->validate([
            'respons_barang' => ['required', 'string', 'max:1000'],
        ]);
    }
}
