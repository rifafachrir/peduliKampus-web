<?php

namespace App\Http\Controllers;

use App\Models\LaporanBarang;
use App\Models\Notifikasi;
use App\Models\ResponBarang;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ResponBarangController extends Controller
{
    public function store(Request $request, LaporanBarang $laporanBarang): RedirectResponse
    {
        $pengirim = $request->user();
        $validated = $this->validasi($request, $laporanBarang);
        $tagIds = array_map('intval', $validated['tag_user_ids'] ?? []);
        $respons = $laporanBarang->respons()->make(['respons_barang' => $validated['respons_barang']]);
        $respons->user()->associate($pengirim);
        $respons->nama_barang = $laporanBarang->nama_barang;
        $respons->tanggal_respons = today();

        $laporanBarang->getConnection()->transaction(function () use ($laporanBarang, $pengirim, $respons, $tagIds): void {
            $respons->save();

            $respons->penggunaDitag()->attach($tagIds);
            $this->notifikasiTag($laporanBarang, $pengirim->name, $tagIds);

            if ($pengirim->id !== $laporanBarang->user_id && ! in_array($laporanBarang->user_id, $tagIds, true)) {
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

    public function edit(Request $request, LaporanBarang $laporanBarang, ResponBarang $respon): View
    {
        Gate::authorize('update', $respon);

        $respon->load('penggunaDitag:id,name');
        $pesertaTag = $laporanBarang->pesertaTag($request->user()->id, $respon);

        return view('pages.edit-respon-barang', compact('laporanBarang', 'respon', 'pesertaTag'));
    }

    public function update(Request $request, LaporanBarang $laporanBarang, ResponBarang $respon): RedirectResponse
    {
        Gate::authorize('update', $respon);
        $validated = $this->validasi($request, $laporanBarang, $respon);

        $respon->getConnection()->transaction(function () use ($request, $laporanBarang, $respon, $validated): void {
            $respon = ResponBarang::query()->lockForUpdate()->findOrFail($respon->getKey());
            $respon->update(['respons_barang' => $validated['respons_barang']]);

            if (array_key_exists('tag_user_ids', $validated) || ($validated['tag_dikirim'] ?? false)) {
                $tagIds = array_map('intval', $validated['tag_user_ids'] ?? []);
                $perubahan = $respon->penggunaDitag()->sync($tagIds);

                $this->notifikasiTag($laporanBarang, $request->user()->name, $perubahan['attached']);
            }
        });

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

    /** @return array{respons_barang: string, tag_user_ids?: list<int|string>, tag_dikirim?: bool|string} */
    private function validasi(Request $request, LaporanBarang $laporanBarang, ?ResponBarang $respon = null): array
    {
        $pesertaIds = $laporanBarang->pesertaTag($request->user()->id, $respon)->modelKeys();

        return $request->validate([
            'respons_barang' => ['required', 'string', 'max:1000'],
            'tag_dikirim' => ['sometimes', 'boolean'],
            'tag_user_ids' => ['sometimes', 'array', 'list'],
            'tag_user_ids.*' => ['required', 'integer', 'distinct', Rule::in($pesertaIds)],
        ], [
            'tag_user_ids.*.in' => 'Pengguna yang ditag harus terlibat dalam postingan ini.',
            'tag_user_ids.*.distinct' => 'Pengguna yang sama hanya dapat ditag satu kali.',
        ]);
    }

    /** @param list<int|string> $tagIds */
    private function notifikasiTag(LaporanBarang $laporanBarang, string $namaPengirim, array $tagIds): void
    {
        if ($tagIds === []) {
            return;
        }

        $notifikasi = Notifikasi::create([
            'judul_notifikasi' => 'Anda ditag di Lost & Found',
            'jenis_notifikasi' => Notifikasi::JENIS_LOST_FOUND,
            'deskripsi_notifikasi' => "{$namaPengirim} menandai Anda dalam respons pada postingan {$laporanBarang->nama_barang}.",
            'link' => route('detailLostFound', $laporanBarang, absolute: false).'#respons',
            'laporan_barang_id' => $laporanBarang->getKey(),
        ]);

        $notifikasi->users()->attach($tagIds);
    }
}
