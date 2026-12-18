<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengelola\UpdateTindakLanjutRequest;
use App\Models\LaporanFasilitas;
use App\Models\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

// use App\Models\PermintaanPeninjauanUlang;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $laporans = LaporanFasilitas::tampil()
            ->cari($request->query('q'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->query('status')))
            ->when($request->filled('jenis_fasilitas'), fn ($q) => $q->where('jenis_fasilitas', $request->query('jenis_fasilitas')))
            ->when($request->filled('ruangan'), fn ($q) => $q->where('ruangan', $request->query('ruangan')))
            ->when($request->boolean('prioritas'), fn ($q) => $q->mendekatiBatas())
            ->orderByRaw("CASE status WHEN 'Menunggu' THEN 1 WHEN 'Diproses' THEN 2 WHEN 'Selesai' THEN 3 ELSE 4 END")
            ->orderBy('created_at')
            ->paginate(10)
            ->withQueryString();

        $ringkasan = [
            'masuk' => LaporanFasilitas::where('status', 'Menunggu')->count(),
            'mendekati' => LaporanFasilitas::mendekatiBatas()->count(),
            'diproses' => LaporanFasilitas::where('status', 'Diproses')->count(),
            'selesai' => LaporanFasilitas::where('status', 'Selesai')
                ->whereMonth('selesai_pada', now()->month)
                ->whereYear('selesai_pada', now()->year)
                ->count(),
        ];

        $jenisFasilitas = LaporanFasilitas::select('jenis_fasilitas')
            ->distinct()
            ->orderBy('jenis_fasilitas')
            ->pluck('jenis_fasilitas');
        $daftarRuangan = LaporanFasilitas::select('ruangan')
            ->distinct()
            ->orderBy('ruangan')
            ->pluck('ruangan');

        return view('pengelola.laporan.index', compact(
            'laporans',
            'ringkasan',
            'jenisFasilitas',
            'daftarRuangan'
        ));
    }

    public function show(LaporanFasilitas $laporan)
    {
        $laporan->load([
            'tindakLanjuts.pengelola',
            'tindakLanjuts.permintaanPeninjauanUlang',
            'permintaanPeninjauanUlang.pelapor',
        ]);

        $jumlahResponsPeninjauanUlang = $laporan->tindakLanjuts()
            ->where('tipe', 'pengelola')
            ->whereNotNull('permintaan_peninjauan_ulang_id')
            ->count();

        $sisaResponsPeninjauanUlang = max(
            0,
            2 - $jumlahResponsPeninjauanUlang
        );

        $permintaanAktif = $laporan->permintaanPeninjauanUlang()
            ->where('status', 'Menunggu')
            ->latest()
            ->first();

        return view('pengelola.laporan.show', compact(
            'laporan',
            'jumlahResponsPeninjauanUlang',
            'sisaResponsPeninjauanUlang',
            'permintaanAktif'
        ));
    }

    public function update(UpdateTindakLanjutRequest $request, LaporanFasilitas $laporan): RedirectResponse
    {
        $berhasil = DB::transaction(function () use ($request, $laporan): bool {
            $laporan = LaporanFasilitas::lockForUpdate()->findOrFail($laporan->getKey());

            if ($laporan->sudah_ditutup) {
                return false;
            }

            $permintaan = $laporan->permintaanPeninjauanUlang()
                ->where('status', 'Menunggu')
                ->latest()
                ->first();

            if ($permintaan) {

                $jumlahRespons = $laporan->tindakLanjuts()
                    ->where('tipe', 'pengelola')
                    ->whereNotNull('permintaan_peninjauan_ulang_id')
                    ->count();

                if ($jumlahRespons >= 2) {
                    abort(403, 'Kesempatan respons peninjauan ulang sudah habis.');
                }
            }

            if ($laporan->user_id !== null) {
                $notifikasi = Notifikasi::create([
                    'judul_notifikasi' => 'Respons baru laporan fasilitas',
                    'jenis_notifikasi' => Notifikasi::JENIS_LAPORAN_FASILITAS,
                    'deskripsi_notifikasi' => "Pengelola merespons laporan {$laporan->kode_laporan} - {$laporan->judul}. Status: {$request->status}. {$request->catatan}",
                    'link' => route('laporan.show', $laporan, absolute: false),
                ]);

                $notifikasi->users()->attach($laporan->user_id);
            }

            $path = $request->hasFile('foto_bukti')
                ? $request->file('foto_bukti')->store('bukti-perbaikan', 'public')
                : null;
            throw_if($path === false, RuntimeException::class, 'Foto bukti gagal disimpan.');

            $laporan->tindakLanjuts()->create([
                'user_id' => $request->user()?->id,
                'status' => $request->status,
                'catatan' => $request->catatan,
                'foto_bukti_path' => $path,
                'tipe' => 'pengelola',
                'permintaan_peninjauan_ulang_id' => $permintaan?->id,
            ]);

            $laporan->update([
                'status' => $request->status,
                'selesai_pada' => in_array($request->status, ['Selesai', 'Ditolak']) ? now() : null,
                'alasan_penolakan' => $request->status === 'Ditolak' ? $request->catatan : null,
            ]);

            // Tandai permintaan sudah ditangani jika laporan ditutup
            if ($permintaan && in_array($request->status, ['Selesai', 'Ditolak'])) {
                $permintaan->update([
                    'status' => $request->status,
                ]);
            }

            return true;
        });

        if (! $berhasil) {
            return back()->with('error', 'Laporan ini sudah ditutup dan tidak bisa diubah.');
        }

        return redirect()
            ->route('pengelola.laporan.index')
            ->with('success', "Respons untuk #{$laporan->kode_laporan} berhasil disimpan.");
    }
}
