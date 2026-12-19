<?php

namespace App\View\Components;

use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\Component;
use Illuminate\View\View;

class PopupNotifikasi extends Component
{
    public function __construct(private User $user) {}

    public function render(): View
    {
        /** @var Collection<int, Notifikasi> $notifikasi */
        $notifikasi = $this->user->notifikasi()->latest('notifikasi.created_at')
            ->orderByDesc('notifikasi.id_notifikasi')->get();

        return view('components.popup-notifikasi', [
            'versi' => hash('sha256', $notifikasi->toJson().csrf_token()),
            'notifikasi' => $notifikasi,
            'jumlahBelumDibaca' => $notifikasi->where('pivot.status', false)->count(),
        ]);
    }
}
