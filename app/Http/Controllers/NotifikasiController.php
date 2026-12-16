<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function baca(Request $request, string $notifikasi): RedirectResponse
    {
        $notifikasiUser = $request->user()->notifikasi();
        $pesan = $notifikasiUser->findOrFail($notifikasi);

        $notifikasiUser->updateExistingPivot($pesan->getKey(), ['status' => true]);

        return redirect()->to($pesan->link, 303);
    }

    public function bacaSemua(Request $request): RedirectResponse
    {
        $request->user()->notifikasi()->wherePivot('status', false)->newPivotQuery()->update(['status' => true]);

        return back(303)->with('buka_notifikasi', true);
    }
}
