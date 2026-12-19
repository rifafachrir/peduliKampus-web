<div x-data="popupNotifikasi" x-on:resize.window="posisikan()"
    data-url="{{ route('notifikasi.index') }}" data-versi="{{ $versi }}"
    x-on:visibilitychange.document="aturPolling()" x-on:online.window="aturPolling()" x-on:offline.window="aturPolling()"
    x-init="if ($el.dataset.bukaOtomatis) $nextTick(() => buka())"
    @if (session('buka_notifikasi')) data-buka-otomatis="true" @endif>
    <button type="button" x-ref="tombolNotifikasi" x-on:click="buka()"
        aria-haspopup="dialog" aria-controls="popup-notifikasi" aria-label="Notifikasi, {{ $jumlahBelumDibaca }} belum dibaca"
        class="relative rounded-md border border-gray-300 bg-white p-2 text-gray-700 shadow-sm hover:bg-gray-50">
        <x-icon name="bell" class="!size-5" />
        @if ($jumlahBelumDibaca > 0)
            <span aria-hidden="true" class="absolute -right-1.5 -top-1.5 grid h-4 min-w-4 place-items-center rounded-full border border-white bg-orange-600 px-0.5 text-[10px] font-bold leading-none text-white">{{ $jumlahBelumDibaca }}</span>
        @endif
    </button>

    <dialog id="popup-notifikasi" x-ref="popupNotifikasi" aria-labelledby="judul-notifikasi" aria-describedby="pengantar-notifikasi"
        x-on:click.self="$el.close()"
        class="fixed bottom-auto right-auto top-[var(--posisi-atas,0px)] m-0 max-h-[calc(100dvh-var(--posisi-atas,0px)-1rem)] w-[calc(100%-2rem)] max-w-xs flex-col overflow-hidden rounded-xl border border-[#dce5df] bg-white p-0 text-[#1d2520] open:flex backdrop:bg-white/25 backdrop:backdrop-blur-sm">
        <div class="flex min-h-0 flex-col">
            <div class="shrink-0 border-b border-[#e2e9e4] p-3">
                <div class="flex items-center gap-2">
                    <span class="grid size-7 shrink-0 place-items-center rounded-lg bg-[#dcebe0] text-[#164b36]">
                        <x-icon name="bell" />
                    </span>
                    <h2 id="judul-notifikasi" class="text-base font-bold">Notifikasi</h2>
                    @if ($jumlahBelumDibaca > 0)
                        <span class="rounded-full bg-[#dcebe0] px-2 py-0.5 text-[11px] font-semibold text-[#164b36]">{{ $jumlahBelumDibaca }} baru</span>
                    @endif
                    <button type="button" autofocus x-on:click="$refs.popupNotifikasi.close()" aria-label="Tutup notifikasi"
                        class="ml-auto grid size-7 shrink-0 place-items-center rounded-lg bg-[#f1f4ef] text-base hover:bg-[#e3ebe4]">&times;</button>
                </div>
                <p id="pengantar-notifikasi" class="mt-2 text-xs text-[#535f57]">Pembaruan laporan fasilitas dan Lost &amp; Found.</p>
            </div>

            <ul class="min-h-0 divide-y divide-[#e2e9e4] overflow-y-auto overscroll-contain">
                @forelse ($notifikasi as $pesan)
                    <li x-data="isiNotifikasi" x-init="$nextTick(() => amatiTeks())"
                        @class(['bg-[#f2f7f3]' => ! $pesan->pivot->status])>
                        <form method="POST" action="{{ route('notifikasi.baca', $pesan) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="flex w-full items-start gap-2 px-3 py-2 text-left hover:bg-[#e8f2eb] focus-visible:-outline-offset-2 focus-visible:outline-[#1a4731]">
                                <span class="grid size-7 shrink-0 place-items-center rounded-lg bg-[#e5f1e8] text-[#164b36]">
                                    <x-icon :name="$pesan->jenis_notifikasi === \App\Models\Notifikasi::JENIS_LOST_FOUND ? 'message' : 'bell'" />
                                </span>
                                <span class="min-w-0 flex-1 [overflow-wrap:anywhere]">
                                    <span class="flex items-start justify-between gap-2 text-[11px] leading-4">
                                        <span class="font-semibold text-[#164b36]">{{ $pesan->jenis_notifikasi }}</span>
                                        <span class="flex shrink-0 items-center gap-1.5 text-[#535f57]">
                                            <time datetime="{{ $pesan->created_at->toAtomString() }}">{{ $pesan->created_at->locale('id')->translatedFormat('j M') }} • {{ $pesan->created_at->format('H:i') }}</time>
                                            @unless ($pesan->pivot->status)
                                                <span class="size-1.5 rounded-full bg-[#005139]" aria-hidden="true"></span>
                                                <span class="sr-only">Belum dibaca</span>
                                            @endunless
                                        </span>
                                    </span>
                                    <span id="isi-notifikasi-{{ $pesan->getKey() }}" class="mt-0.5 block text-xs leading-4">
                                        <span x-ref="judul" x-bind:class="lengkap ? 'block' : 'line-clamp-1'"
                                            @class(['font-semibold' => ! $pesan->pivot->status])>{{ $pesan->judul_notifikasi }}</span>
                                        <span x-ref="deskripsi" x-bind:class="lengkap ? 'block' : 'line-clamp-2'"
                                            class="mt-0.5 text-[#535f57]">{{ $pesan->deskripsi_notifikasi }}</span>
                                    </span>
                                </span>
                            </button>
                        </form>
                        <button type="button" x-show="terpotong" style="display: none"
                            x-on:click="lengkap = !lengkap" x-bind:aria-expanded="lengkap"
                            aria-controls="isi-notifikasi-{{ $pesan->getKey() }}"
                            x-text="lengkap ? 'Tampilkan lebih sedikit' : 'Lihat selengkapnya'"
                            class="mb-1 ml-11 rounded py-1 text-xs font-semibold text-[#164b36] hover:underline"></button>
                    </li>
                @empty
                    <li class="px-3 py-6 text-center text-xs text-[#535f57]">Belum ada notifikasi.</li>
                @endforelse
            </ul>

            <form method="POST" action="{{ route('notifikasi.baca-semua') }}" class="flex shrink-0 justify-end border-t border-[#e2e9e4] px-3 py-2">
                @csrf
                @method('PATCH')
                <button type="submit" @disabled($jumlahBelumDibaca === 0)
                    class="rounded-lg bg-[#f1f4ef] px-2.5 py-1.5 text-[11px] font-semibold text-[#164b36] enabled:hover:bg-[#e3ebe4] disabled:opacity-50">
                    Tandai semua dibaca
                </button>
            </form>
        </div>
    </dialog>
</div>
