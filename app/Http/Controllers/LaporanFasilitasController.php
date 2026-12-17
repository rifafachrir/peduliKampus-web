<?php

namespace App\Http\Controllers;

use App\Models\LaporanFasilitas;
use Illuminate\Http\Request;

class LaporanFasilitasController extends Controller
{
    public function index(Request $request)
    {
        $query = LaporanFasilitas::tampil();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->search . '%')
                  ->orWhere('gedung', 'like', '%' . $request->search . '%')
                  ->orWhere('ruangan', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('gedung')) {
        $query->where('gedung', $request->gedung);
        }
        
        if ($request->filled('ruangan')) {
            $query->where('ruangan', $request->ruangan);
        }

        if ($request->filled('fasilitas')) {
            $query->where('jenis_fasilitas', $request->fasilitas);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $laporan = $query->latest()->paginate(10);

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

        return view('pages.laporan', compact('laporan', 'totalAktif', 'totalDiproses', 'totalSelesai'));
    }

    public function create()
    {
        return view('pages.buat-laporan');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'gedung' => 'required|string',
            'ruangan' => 'required|string',
            'jenis_fasilitas' => 'required|string',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        $validated['kode_laporan'] = 'LAP-' . date('Y') . '-' . str_pad(LaporanFasilitas::count() + 1, 3, '0', STR_PAD_LEFT);
        $validated['status'] = 'Menunggu';
        $validated['user_id'] = auth()->id();

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('laporan_foto', 'public');
        }

        LaporanFasilitas::create($validated);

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
            'status'  => $laporan->status,
            'catatan' => $validated['catatan'],
            'tipe'    => 'pelapor',
        ]);

        return back()->with('success', 'Tindak lanjut berhasil dikirim.');
    }

    public function edit($id) {}
    public function update(Request $request, $id) {}
    public function destroy($id) {}
}