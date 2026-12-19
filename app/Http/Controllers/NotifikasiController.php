<?php

namespace App\Http\Controllers;

use App\View\Components\PopupNotifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class NotifikasiController extends Controller
{
    public function index(Request $request): Response
    {
        $popup = (new PopupNotifikasi($request->user()))->render();

        if ($request->header('X-Versi-Notifikasi') === $popup->getData()['versi']) {
            return response()->noContent();
        }

        return response($popup)->header('Cache-Control', 'private, no-store');
    }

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
