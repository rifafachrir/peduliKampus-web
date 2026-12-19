<?php

namespace App\Http\Controllers;

use App\Models\LaporanFasilitas;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class LaporanFasilitasController extends Controller
{
    public function map(Request $request): View
    {
        $laporan = LaporanFasilitas::tampil()->latest()->orderByDesc('id')->get([
            'id', 'kode_laporan', 'judul', 'gedung', 'ruangan', 'jenis_fasilitas', 'status', 'selesai_pada',
        ]);
        $daftarFasilitas = $this->daftarFasilitas($laporan);
        $daftarGedung = array_map('strval', array_keys($daftarFasilitas));
        $gedung = $request->query('gedung');

        if (! in_array($gedung, $daftarGedung, true)) {
            $gedung = $daftarGedung[0];
        }

        $laporanPerRuangan = $laporan->whereStrict('gedung', $gedung)->groupBy('ruangan');
        $ruangan = [];

        foreach ($daftarFasilitas[$gedung] as $namaRuangan => $daftarJenisFasilitas) {
            $laporanRuangan = $laporanPerRuangan->get($namaRuangan, collect());
            $fasilitas = [];

            foreach ($daftarJenisFasilitas as $jenisFasilitas) {
                $laporanFasilitas = $laporanRuangan->whereStrict('jenis_fasilitas', $jenisFasilitas);
                $fasilitas[$jenisFasilitas] = $this->statusFasilitas($laporanFasilitas);
            }

            $ruangan[] = [
                'nama' => $namaRuangan,
                'status' => $this->statusFasilitas($laporanRuangan),
                'menunggu' => $laporanRuangan->where('status', 'Menunggu')->count(),
                'diproses' => $laporanRuangan->where('status', 'Diproses')->count(),
                'fasilitas' => $fasilitas,
                'laporan' => $laporanRuangan,
            ];
        }

        return view('pages.map', compact('daftarGedung', 'gedung', 'ruangan'));
    }

    private function daftarFasilitas(Collection $laporan): array
    {
        $daftarFasilitas = config('fasilitas');

        foreach ($laporan as $item) {
            $fasilitas = $daftarFasilitas[$item->gedung][$item->ruangan] ?? [];

            if (! in_array($item->jenis_fasilitas, $fasilitas, true)) {
                $daftarFasilitas[$item->gedung][$item->ruangan][] = $item->jenis_fasilitas;
            }
        }

        return $daftarFasilitas;
    }

    private function statusFasilitas(Collection $laporan): string
    {
        return match (true) {
            $laporan->contains('status', 'Menunggu') => 'Menunggu',
            $laporan->contains('status', 'Diproses') => 'Diproses',
            default => 'Normal',
        };
    }

    public function index(Request $request)
    {
        $query = LaporanFasilitas::tampil();
        $jenisFasilitas = ['AC', 'Proyektor', 'Wifi', 'Komputer', 'Smart TV', 'Papan Tulis', 'Sanitasi', 'Kelistrikan', 'Kursi & Meja'];

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%'.$request->search.'%')
                    ->orWhere('deskripsi', 'like', '%'.$request->search.'%')
                    ->orWhere('gedung', 'like', '%'.$request->search.'%')
                    ->orWhere('ruangan', 'like', '%'.$request->search.'%');
            });
        }

        $fasilitas = config('fasilitas');
        $daftarGedung = array_keys($fasilitas);
        $daftarRuangan = array_keys(array_replace([], ...array_values($fasilitas)));

        foreach (['gedung' => $daftarGedung, 'ruangan' => $daftarRuangan] as $kolom => $pilihan) {
            if ($request->input($kolom) === 'other') {
                $query->whereNotIn($kolom, $pilihan);
            } elseif ($request->filled($kolom)) {
                $query->where($kolom, $request->input($kolom));
            }
        }

        if ($request->filled('fasilitas')) {
            if ($request->fasilitas === 'other') {
                $query->whereNotIn('jenis_fasilitas', $jenisFasilitas);
            } else {
                $query->where('jenis_fasilitas', $request->fasilitas);
            }
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $laporan = $query->latest()->orderByDesc('id')->paginate(10)->withQueryString();

        $totalAktif = LaporanFasilitas::tampil()
            ->whereIn('status', ['Menunggu', 'Diproses'])
            ->count();

        $totalDiproses = LaporanFasilitas::tampil()
            ->where('status', 'Diproses')
            ->count();

        $totalSelesai = LaporanFasilitas::tampil()
            ->where('status', 'Selesai')
            ->where(function ($q) {
                $q->whereMonth('selesai_pada', now()->month)
                    ->orWhere(function ($q2) {
                        $q2->whereNull('selesai_pada')
                            ->whereMonth('created_at', now()->month);
                    });
            })
            ->count();

        return view('pages.laporan', compact('laporan', 'totalAktif', 'totalDiproses', 'totalSelesai', 'jenisFasilitas', 'daftarGedung', 'daftarRuangan'));
    }

    public function create(): View
    {
        $laporan = LaporanFasilitas::tampil()->get(['gedung', 'ruangan', 'jenis_fasilitas']);
        $daftarFasilitas = $this->daftarFasilitas($laporan);

        return view('pages.buat-laporan', compact('daftarFasilitas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'gedung' => 'required|string',
            'ruangan' => 'required|string',
            'jenis_fasilitas' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'foto' => 'required|image|max:2048',
        ]);

        $validated['kode_laporan'] = 'LAP-'.date('Y').'-'.str_pad(LaporanFasilitas::count() + 1, 3, '0', STR_PAD_LEFT);
        $validated['status'] = 'Menunggu';
        $validated['user_id'] = $request->user()->id;

        $validated['foto'] = $request->file('foto')->store('laporan_foto', 'public');
        throw_if($validated['foto'] === false, RuntimeException::class, 'Foto laporan gagal disimpan.');

        try {
            DB::transaction(function () use ($validated, $request): void {
                $laporan = LaporanFasilitas::create($validated);
                $pengelolaIds = User::where('role', 'pengelola')->pluck('id');

                if ($pengelolaIds->isNotEmpty()) {
                    $notifikasi = Notifikasi::create([
                        'judul_notifikasi' => 'Laporan fasilitas baru',
                        'jenis_notifikasi' => Notifikasi::JENIS_LAPORAN_FASILITAS,
                        'deskripsi_notifikasi' => "{$request->user()->name} mengirim laporan {$laporan->kode_laporan} - {$laporan->judul}.",
                        'link' => route('pengelola.laporan.show', $laporan, absolute: false),
                    ]);

                    $notifikasi->users()->attach($pengelolaIds->all());
                }
            });
        } catch (Throwable $exception) {
            rescue(fn () => Storage::disk('public')->delete($validated['foto']));

            throw $exception;
        }

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil dikirim.');
    }

    public function show($id)
    {
        $laporan = LaporanFasilitas::tampil()
            ->with('tindakLanjuts')
            ->findOrFail($id);

        return view('pages.detail-laporan', compact('laporan'));
    }

    public function storeTindakLanjutPelapor(Request $request, LaporanFasilitas $laporan)
    {
        if (auth()->id() !== $laporan->user_id) {
            abort(403, 'Hanya pelapor yang dapat mengirim tindak lanjut.');
        }

        $validated = $request->validate([
            'catatan' => 'required|string|max:1000',
        ]);

        $laporan->tindakLanjuts()->create([
            'user_id' => auth()->id(),
            'status' => $laporan->status,
            'catatan' => $validated['catatan'],
            'tipe' => 'pelapor',
        ]);

        return back()->with('success', 'Tindak lanjut berhasil dikirim.');
    }

    public function edit($id) {}

    public function update(Request $request, $id) {}

    public function destroy($id) {}
}
