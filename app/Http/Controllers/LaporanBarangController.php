<?php

namespace App\Http\Controllers;

use App\Http\Requests\SimpanLaporanBarangRequest;
use App\Models\LaporanBarang;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class LaporanBarangController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->validate([
            'cari' => ['nullable', 'string', 'max:120'],
            'pemilik' => ['nullable', Rule::in(['saya', 'lainnya'])],
        ]);

        $laporan = LaporanBarang::with('user:id,name')->withCount('respons');

        $kataKunci = $filter['cari'] ?? null;

        if ($kataKunci !== null) {
            $laporan->where(function ($query) use ($kataKunci): void {
                $query->whereLike('nama_barang', "%{$kataKunci}%")
                    ->orWhereLike('lokasi_barang', "%{$kataKunci}%");
            });
        }

        if ($request->user() && ($pemilik = $filter['pemilik'] ?? null)) {
            $laporan->where('user_id', $pemilik === 'saya' ? '=' : '!=', $request->user()->id);
        }

        return view('pages.lostFound', [
            'laporan' => $laporan->latest('bump_date')->orderByDesc('id_laporan_barang')->paginate(10)->appends($filter),
            'filter' => $filter,
        ]);
    }

    public function create(): View
    {
        return view('pages.buat-postingan', [
            'laporanBarang' => new LaporanBarang,
        ]);
    }

    public function store(SimpanLaporanBarangRequest $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'lokasi_barang' => 'required|string',
            'deskripsi_barang' => 'required|string',
            'url_foto_barang' => 'required|image|max:2048'
        ]);
    
        $laporanBarang = $validated->user()->laporanBarang()->make();
        $laporanBarang = $this->simpan($validated, $laporanBarang);

        return to_route('detailLostFound', $laporanBarang)->with('status', 'Laporan berhasil diterbitkan.');
    }

    public function show(LaporanBarang $laporanBarang): View
    {
        $laporanBarang->load('user:id,name');

        return view('pages.detailLostFound', [
            'laporanBarang' => $laporanBarang,
            'respons' => $laporanBarang->respons()->with('user:id,name')
                ->latest('tanggal_respons')->orderByDesc('id_respons_barang')->paginate(15)->fragment('respons'),
        ]);
    }

    public function edit(LaporanBarang $laporanBarang): View
    {
        Gate::authorize('update', $laporanBarang);

        return view('pages.buat-postingan', [
            'laporanBarang' => $laporanBarang,
        ]);
    }

    public function update(SimpanLaporanBarangRequest $request, LaporanBarang $laporanBarang): RedirectResponse
    {
        $this->simpan($request, $laporanBarang);

        return to_route('detailLostFound', $laporanBarang)->with('status', 'Laporan berhasil diperbarui.');
    }

    public function bump(LaporanBarang $laporanBarang): RedirectResponse
    {
        Gate::authorize('bump', $laporanBarang);

        $sekarang = now()->toImmutable();
        $batasKedaluwarsa = $sekarang->subDays(LaporanBarang::UMUR_POSTINGAN_HARI);
        abort_if($laporanBarang->bump_date->lte($batasKedaluwarsa), 404);

        $jumlahDiperbarui = $laporanBarang->newQuery()
            ->whereKey($laporanBarang->getKey())
            ->where('bump_date', '>', $batasKedaluwarsa)
            ->where('bump_date', '<=', $sekarang->subHours(LaporanBarang::JEDA_BUMP_JAM))
            ->update(['bump_date' => $sekarang]);

        if ($jumlahDiperbarui === 0) {
            return to_route('lostFound')->withErrors(['bump' => 'Tunggu 12 jam sejak postingan dibuat atau sejak BUMP terakhir.']);
        }

        return to_route('lostFound')->with('status', 'Postingan berhasil dinaikkan ke atas.');
    }

    public function destroy(LaporanBarang $laporanBarang): RedirectResponse
    {
        Gate::authorize('delete', $laporanBarang);

        $laporanBarang->hapusDenganFoto();

        return to_route('lostFound')->with('status', 'Laporan beserta responsnya berhasil dihapus.');
    }

    public function foto(LaporanBarang $laporanBarang): StreamedResponse
    {
        $foto = $laporanBarang->url_foto_barang;
        abort_if($foto === null, 404);

        $disk = Storage::disk('foto_laporan_barang');
        abort_unless($disk->exists($foto), 404);

        return $disk->response($foto, headers: ['X-Content-Type-Options' => 'nosniff']);
    }

    private function simpan(SimpanLaporanBarangRequest $request, LaporanBarang $laporanBarang): LaporanBarang
    {
        $fotoBaru = $request->file('foto')?->store('laporan-barang', 'foto_laporan_barang');
        throw_if($fotoBaru === false, RuntimeException::class, 'Foto laporan gagal disimpan.');

        try {
            [$laporanBarang, $fotoLama] = $laporanBarang->getConnection()->transaction(function () use ($request, $laporanBarang, $fotoBaru): array {
                if ($laporanBarang->exists) {
                    $laporanBarang = LaporanBarang::lockForUpdate()->findOrFail($laporanBarang->getKey());
                }

                $fotoLama = $laporanBarang->url_foto_barang;
                $laporanBarang->fill($request->safe()->except('foto'));

                if ($fotoBaru !== null) {
                    $laporanBarang->url_foto_barang = $fotoBaru;
                }

                $laporanBarang->save();

                return [$laporanBarang, $fotoLama];
            });
        } catch (Throwable $exception) {
            LaporanBarang::hapusFoto($fotoBaru);

            throw $exception;
        }

        if ($fotoBaru !== null) {
            LaporanBarang::hapusFoto($fotoLama);
        }

        return $laporanBarang;
    }
}
