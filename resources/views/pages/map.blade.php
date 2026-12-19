@extends('layouts.layout')

@section('title', 'Peta Kampus')
@section('active', 'peta')

@section('content')
<main id="peta" class="mx-auto max-w-[1440px] px-3 py-6 sm:px-7 sm:py-9" x-data="{
    room: 0,
    selectRoom(code) {
        this.room = code;
        if (window.matchMedia('(max-width: 1023px)').matches) {
            this.$nextTick(() => {
                this.$refs.detail.focus({ preventScroll: true });
                this.$refs.detail.scrollIntoView({ block: 'start' });
            });
        }
    }
}">
    <h1 class="text-2xl font-bold tracking-tight sm:text-[32px] sm:leading-10">Peta Ruangan &amp; Gedung Kampus</h1>
    <p class="mt-2 max-w-[750px] text-stone-600">Telusuri ruangan per gedung untuk melihat fasilitas serta status laporan keluhan yang aktif.</p>

    <section aria-labelledby="lokasi-kampus" class="mt-6 overflow-hidden rounded-lg border border-[#d7ddd5] bg-white">
        <div class="flex flex-wrap items-center justify-between gap-4 p-4 sm:p-6">
            <div>
                <h2 id="lokasi-kampus" class="text-lg font-bold">Denah Kampus</h2>
                <p class="mt-1 text-sm text-stone-600">Jl. Pendidikan No.15, Cibiru Wetan, Kec. Cileunyi, Kabupaten Bandung, Jawa Barat 40625</p>
                <p class="mt-1 text-sm text-stone-600">-6.9398283, 107.7255140 &middot; 6°56'23.4"S 107°43'31.9"E</p>
            </div>
            <p class="text-sm text-stone-600">Arahkan kursor atau ketuk area denah untuk menyorot lokasi.</p>
        </div>
        <object
            id="peta-kampus"
            type="image/svg+xml"
            data="{{ asset('denah-kampus.svg') }}"
            aria-label="Denah kampus interaktif"
            class="block aspect-[808/370] w-full border-t border-[#d7ddd5]">
            <a href="{{ asset('denah-kampus.svg') }}" class="block p-4 text-sm font-semibold text-emerald-900 underline">Buka denah kampus</a>
        </object>
    </section>

    @php
        $statusStyles = [
            'Normal' => ['label' => 'Normal', 'dot' => 'bg-emerald-800', 'badge' => 'bg-emerald-100 text-emerald-900', 'text' => 'text-emerald-900'],
            'Diproses' => ['label' => 'Diproses', 'dot' => 'bg-amber-700', 'badge' => 'bg-amber-100 text-amber-800', 'text' => 'text-amber-800'],
            'Menunggu' => ['label' => 'Keluhan Baru', 'dot' => 'bg-red-700', 'badge' => 'bg-red-100 text-red-700', 'text' => 'text-red-700'],
        ];
    @endphp
    <form action="{{ route('home') }}" method="GET" class="mb-4 mt-6 flex flex-col gap-2 text-sm sm:flex-row sm:items-center lg:mt-10">
        <label for="gedung">Gedung</label>
        <select id="gedung" name="gedung" x-on:change="$el.form.requestSubmit()" class="min-h-[44px] w-max min-w-0 text-base sm:w-auto rounded-md border border-stone-200 bg-white px-3 py-2.5 sm:text-base">
            @foreach ($daftarGedung as $namaGedung)
                <option value="{{ $namaGedung }}" @selected($gedung === $namaGedung)>{{ $namaGedung }}</option>
            @endforeach
        </select>
    </form>
    <div class="grid items-start gap-6 lg:grid-cols-[2.06fr_1fr]">
        <section class="rounded-lg border border-[#d7ddd5] bg-white p-4 sm:p-6 lg:flex lg:h-0 lg:min-h-full lg:flex-col">
            <div class="flex shrink-0 flex-wrap items-center justify-between gap-4 border-b pb-4">
                <h2 class="flex items-center gap-2 text-lg font-bold xl:text-xl">
                    <svg class="h-5 w-5 shrink-0 text-emerald-900" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="m3 5 6-2 6 2 6-2v16l-6 2-6-2-6 2ZM9 3v16m6-14v16"/>
                    </svg>
                    Denah {{ $gedung }}
                </h2>
                <ul class="flex flex-wrap gap-x-3 gap-y-2 text-xs sm:text-sm text-stone-600">
                    <li><span class="inline-block h-2.5 w-2.5 rounded-full bg-emerald-800"></span> Tidak Ada Keluhan Aktif</li>
                    <li><span class="inline-block h-2.5 w-2.5 rounded-full bg-amber-700"></span> Sedang Diproses</li>
                    <li><span class="inline-block h-2.5 w-2.5 rounded-full bg-red-700"></span> Ada Keluhan Baru</li>
                </ul>
            </div>
            <div class="mt-4 grid max-h-[calc(5*var(--tinggi-kartu)+3rem+2px)] auto-rows-[var(--tinggi-kartu)] grid-cols-1 gap-2 overflow-y-auto overscroll-contain rounded-md border bg-[#f2f4ef] p-2 [--tinggi-kartu:10rem] min-[360px]:grid-cols-2 sm:mt-6 sm:max-h-[calc(5*var(--tinggi-kartu)+6.5rem+2px)] sm:grid-cols-3 sm:gap-4 sm:p-5 sm:[--tinggi-kartu:11rem] lg:min-h-0 lg:flex-1">
                @foreach ($ruangan as $item)
                    @php($style = $statusStyles[$item['status']])
                    <button type="button" x-on:click="selectRoom({{ $loop->index }})" x-bind:aria-pressed="room === {{ $loop->index }}"
                        aria-controls="detail" class="rounded-md border bg-white p-2.5 text-left text-sm sm:p-4 aria-pressed:bg-emerald-50 transition hover:border-emerald-700 focus-visible:outline-emerald-800 aria-pressed:border-emerald-900 aria-pressed:ring-1 aria-pressed:ring-emerald-900">
                        <span class="flex items-center justify-between gap-2 break-words font-semibold [overflow-wrap:anywhere]">
                            {{ $item['nama'] }}
                            <span class="relative h-2.5 w-2.5 shrink-0 rounded-full {{ $style['dot'] }}"><span class="sr-only">{{ $style['label'] }}</span></span>
                        </span>
                        <span class="my-2 block text-stone-600">{{ count($item['fasilitas']) }} fasilitas</span>
                        <span class="font-medium {{ $style['text'] }}">
                            @if ($item['menunggu'] || $item['diproses'])
                                @if ($item['menunggu'])
                                    {{ $item['menunggu'] }} keluhan baru
                                @endif
                                @if ($item['menunggu'] && $item['diproses'])
                                    &middot;
                                @endif
                                @if ($item['diproses'])
                                    {{ $item['diproses'] }} sedang diproses
                                @endif
                            @else
                                Tidak ada keluhan aktif
                            @endif
                        </span>
                    </button>
                @endforeach
            </div>
        </section>
        <aside id="detail" x-ref="detail" tabindex="-1" aria-label="Detail ruangan" aria-live="polite" class="scroll-mt-3 outline-none rounded-lg border border-[#d7ddd5] bg-white p-4 sm:p-6">
            @foreach ($ruangan as $item)
                @php($style = $statusStyles[$item['status']])
                <div x-show="room === {{ $loop->index }}" @unless($loop->first) x-cloak @endunless>
                    <div class="flex flex-wrap items-start justify-between gap-2 border-b pb-5">
                        <div>
                            <p class="font-mono text-sm font-semibold uppercase tracking-wide text-emerald-900">{{ $gedung }}</p>
                            <h2 class="my-1 text-xl font-bold">{{ $item['nama'] }}</h2>
                        </div>
                        <span class="rounded px-2 py-1 text-sm font-semibold {{ $style['badge'] }}">{{ $style['label'] }}</span>
                    </div>
                    <h3 class="mt-5 text-sm font-medium">Fasilitas Tersedia</h3>
                    <dl class="mt-1 divide-y text-sm sm:text-base">
                        @foreach ($item['fasilitas'] as $namaFasilitas => $status)
                            <div class="flex justify-between gap-2 py-3">
                                <dt>{{ $namaFasilitas }}</dt>
                                <dd class="text-sm font-semibold {{ $statusStyles[$status]['text'] }}">{{ $statusStyles[$status]['label'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    <div class="mt-4 rounded-md border bg-[#f2f4ef] p-4 text-sm">
                        <h3 class="mb-1 font-medium">Laporan Fasilitas Ruangan</h3>
                        <ul class="max-h-60 divide-y divide-stone-200 overflow-y-auto overscroll-contain break-words">
                            @forelse ($item['laporan'] as $laporan)
                                <li class="py-3">
                                    <a href="{{ route('laporan.show', $laporan) }}" class="font-semibold text-emerald-900 underline underline-offset-2">{{ $laporan->judul }}</a>
                                    <p class="mt-1 text-stone-600">{{ $laporan->kode_laporan }} &middot; {{ $laporan->jenis_fasilitas }}</p>
                                    <p class="mt-1 text-stone-600">{{ $laporan->status }}@if ($laporan->selesai_pada) &middot; {{ $laporan->selesai_pada->translatedFormat('d M Y') }}@endif</p>
                                </li>
                            @empty
                                <li class="text-stone-600">Belum ada laporan fasilitas yang ditampilkan.</li>
                            @endforelse
                        </ul>
                    </div>
                    <a href="{{ route('laporan.create', ['gedung' => $gedung, 'ruangan' => $item['nama']]) }}" class="mt-6 flex w-full items-center justify-center gap-2 rounded-md bg-[#00452f] px-2 py-3 text-sm font-medium text-white sm:text-base">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" fill="none" aria-hidden="true">
                            <path d="M12 3 2 21h20L12 3Zm0 6v5m0 2v2"/>
                        </svg>
                        Laporkan Fasilitas Ruangan Ini
                    </a>
                </div>
            @endforeach
            <button type="button" class="mt-2 min-h-[44px] w-full text-sm font-semibold text-emerald-900 lg:hidden"
                x-on:click="$root.querySelector('[aria-pressed=true]').focus()">
                Kembali ke denah
            </button>
        </aside>
    </div>
</main>
@endsection
