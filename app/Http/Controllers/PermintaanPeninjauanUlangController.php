<?php

namespace App\Http\Controllers;

use App\Models\LaporanFasilitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PermintaanPeninjauanUlangController extends Controller
{
    public function store(Request $request, LaporanFasilitas $laporan)
    {
        // Pastikan yang mengajukan adalah pemilik laporan
        if ($request->user()->id !== $laporan->user_id) {
            abort(403, 'Kamu tidak memiliki akses ke laporan ini.');
        }

        // Peninjauan ulang hanya boleh untuk laporan Selesai
        if ($laporan->status !== 'Selesai') {
            return back()->with('error', 'Peninjauan ulang hanya dapat diajukan pada laporan yang sudah selesai.');
        }

        // Hitung seluruh respons pengelola yang sudah diberikan
        $jumlahRespons = $laporan->tindakLanjuts()
            ->where('tipe', 'pengelola')
            ->whereNotNull('permintaan_peninjauan_ulang_id')
            ->count();

        if ($jumlahRespons >= 2) {
            return back()->with('error', 'Kesempatan peninjauan ulang sudah habis.');
        }

        $validated = $request->validate([
            'alasan' => 'required|string|max:1000',
            'foto_bukti' => 'nullable|image|max:2048',
        ]);

        DB::transaction(function () use ($request, $laporan, $validated) {

            $fotoPath = null;

            if ($request->hasFile('foto_bukti')) {
                $fotoPath = $request->file('foto_bukti')
                    ->store('peninjauan-ulang', 'public');
            }

            $laporan->permintaanPeninjauanUlang()->create([
                'user_id' => $request->user()->id,
                'alasan' => $validated['alasan'],
                'foto_bukti_path' => $fotoPath,
                'status' => 'Menunggu',
            ]);

            $laporan->update([
                'status' => 'Menunggu',
                'selesai_pada' => null,
                'alasan_penolakan' => null,
            ]);
        });

        return redirect()
            ->route('laporan.show', $laporan->id)
            ->with('success', 'Permintaan peninjauan ulang berhasil dikirim.');
    }
}

