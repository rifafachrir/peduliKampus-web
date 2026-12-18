@extends('layouts.layout')

@section('title', 'Peta Kampus')
@section('active', 'peta')

@section('content')
<main id="peta" class="mx-auto max-w-[1440px] px-3 py-6 sm:px-7 sm:py-9" x-data="{
    room: 'B.302',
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
    <img src="{{ asset('denahKampus.jpeg') }}" alt="Foto Denah Kampus" width="w-max" alt="">
    <h1 class="text-2xl font-bold tracking-tight sm:text-[32px] sm:leading-10">Peta Ruangan &amp; Gedung Kampus</h1>
    <p class="mt-2 max-w-[750px] text-stone-600">Telusuri denah ruangan per gedung dan lantai untuk melihat ketersediaan fasilitas serta status laporan keluhan yang aktif.</p>

    <div class="mb-4 mt-6 flex flex-col gap-2 text-sm sm:flex-row sm:items-center lg:mt-10">
        <label for="gedung">Gedung</label>
        <select id="gedung" class="min-h-[44px] w-full min-w-0 text-base sm:w-auto rounded-md border border-stone-200 bg-white px-3 py-2.5 sm:text-base">
            <option>Gedung Teknik Sipil (Blok B)</option>
        </select>
    </div>
    <div class="grid items-start gap-6 lg:grid-cols-[2.06fr_1fr]">
        <section class="rounded-lg border border-[#d7ddd5] bg-white p-4 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b pb-4">
                <h2 class="flex items-center gap-2 text-lg font-bold xl:text-xl">
                    <svg class="h-5 w-5 shrink-0 text-emerald-900" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="m3 5 6-2 6 2 6-2v16l-6 2-6-2-6 2ZM9 3v16m6-14v16"/>
                    </svg>
                    Denah Gedung Teknik Sipil — Lantai 3
                </h2>
                <ul class="flex flex-wrap gap-x-3 gap-y-2 text-xs sm:text-sm text-stone-600">
                    <li><span class="inline-block h-2.5 w-2.5 rounded-full bg-emerald-800"></span> Fasilitas Normal</li>
                    <li><span class="inline-block h-2.5 w-2.5 rounded-full bg-amber-700"></span> Sedang Diproses</li>
                    <li><span class="inline-block h-2.5 w-2.5 rounded-full bg-red-700"></span> Ada Keluhan Baru</li>
                </ul>
            </div>
            <div class="mt-4 grid grid-cols-1 gap-2 min-[360px]:grid-cols-2 sm:mt-6 sm:gap-4 rounded-md border bg-[#f2f4ef] p-2 sm:grid-cols-3 sm:p-5">
                <button type="button" x-on:click="selectRoom('B.301')" x-bind:aria-pressed="room === 'B.301'"
                    aria-controls="detail" class="rounded-md border bg-white p-2.5 text-left text-sm sm:p-4 aria-pressed:bg-emerald-50 transition hover:border-emerald-700 focus-visible:outline-emerald-800 aria-pressed:border-emerald-900 aria-pressed:ring-1 aria-pressed:ring-emerald-900">
                    <span class="flex items-center justify-between font-semibold">B.301
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-800"><span class="sr-only">Normal</span></span>
                    </span>
                    <span class="my-2 block font-medium">Ruang Kuliah B.301</span>
                    <span class="text-stone-600">AC, Proyektor, 45 Kursi</span>
                </button>
                <button type="button" x-on:click="selectRoom('B.302')" x-bind:aria-pressed="room === 'B.302'"
                    aria-controls="detail" class="rounded-md border bg-white p-2.5 text-left text-sm sm:p-4 aria-pressed:bg-emerald-50 transition hover:border-emerald-700 focus-visible:outline-emerald-800 aria-pressed:border-emerald-900 aria-pressed:ring-1 aria-pressed:ring-emerald-900">
                    <span class="flex items-center justify-between font-semibold">B.302
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-800"><span class="sr-only">Normal</span></span>
                    </span>
                    <span class="my-2 block font-medium">Ruang Kuliah B.302</span>
                    <span class="text-emerald-900">AC baru selesai diperbaiki</span>
                </button>
                <button type="button" x-on:click="selectRoom('B.303')" x-bind:aria-pressed="room === 'B.303'"
                    aria-controls="detail" class="col-span-full sm:col-span-1 rounded-md border bg-white p-2.5 text-left text-sm sm:p-4 aria-pressed:bg-emerald-50 transition hover:border-emerald-700 focus-visible:outline-emerald-800 aria-pressed:border-emerald-900 aria-pressed:ring-1 aria-pressed:ring-emerald-900">
                    <span class="flex items-center justify-between font-semibold">B.303
                        <span class="h-2.5 w-2.5 rounded-full bg-amber-700"><span class="sr-only">Diproses</span></span>
                    </span>
                    <span class="my-2 block font-medium">Lab Struktur & Material</span>
                    <span class="text-amber-800">1 keluhan sedang diproses</span>
                </button>
                <div class="flex flex-wrap justify-between gap-2 border-y px-1 py-3 text-xs sm:px-3 sm:text-sm text-stone-600 col-span-full">
                    <span>Koridor Utama Lantai 3</span>
                    <span class="flex items-center gap-2">
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M3 3h18v18H3zM4 16h5v-5h5V6h6"/>
                        </svg>
                        Tangga &amp; Lift Barat
                    </span>
                </div>
                <button type="button" x-on:click="selectRoom('B.304')" x-bind:aria-pressed="room === 'B.304'"
                    aria-controls="detail" class="rounded-md border bg-white p-2.5 text-left text-sm sm:p-4 aria-pressed:bg-emerald-50 transition hover:border-emerald-700 focus-visible:outline-emerald-800 aria-pressed:border-emerald-900 aria-pressed:ring-1 aria-pressed:ring-emerald-900">
                    <span class="flex items-center justify-between font-semibold">B.304
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-800"><span class="sr-only">Normal</span></span>
                    </span>
                    <span class="my-2 block font-medium">Ruang Dosen Sipil</span>
                    <span class="text-stone-600">AC, Wi-Fi, Printer</span>
                </button>
                <button type="button" x-on:click="selectRoom('B.305')" x-bind:aria-pressed="room === 'B.305'"
                    aria-controls="detail" class="rounded-md border bg-white p-2.5 text-left text-sm sm:p-4 aria-pressed:bg-emerald-50 transition hover:border-emerald-700 focus-visible:outline-emerald-800 aria-pressed:border-emerald-900 aria-pressed:ring-1 aria-pressed:ring-emerald-900">
                    <span class="flex items-center justify-between font-semibold">B.305
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-800"><span class="sr-only">Normal</span></span>
                    </span>
                    <span class="my-2 block font-medium">Ruang Seminar Kecil</span>
                    <span class="text-stone-600">Proyektor, Audio, Podium</span>
                </button>
                <button type="button" x-on:click="selectRoom('WC-B3')" x-bind:aria-pressed="room === 'WC-B3'"
                    aria-controls="detail" class="col-span-full sm:col-span-1 rounded-md border bg-white p-2.5 text-left text-sm sm:p-4 aria-pressed:bg-emerald-50 transition hover:border-emerald-700 focus-visible:outline-emerald-800 aria-pressed:border-emerald-900 aria-pressed:ring-1 aria-pressed:ring-emerald-900">
                    <span class="flex items-center justify-between font-semibold">WC-B3
                        <span class="h-2.5 w-2.5 rounded-full bg-red-700"><span class="sr-only">Keluhan Baru</span></span>
                    </span>
                    <span class="my-2 block font-medium">Toilet Sayap Timur</span>
                    <span class="text-red-700">1 keluhan menunggu respons</span>
                </button>
            </div>
        </section>
        <aside id="detail" x-ref="detail" tabindex="-1" aria-label="Detail ruangan" aria-live="polite" class="scroll-mt-3 outline-none rounded-lg border border-[#d7ddd5] bg-white p-4 sm:p-6">
            <div x-show="room === 'B.301'" x-cloak>
                <div class="flex flex-wrap items-start justify-between gap-2 border-b pb-5">
                    <div>
                        <p class="font-mono text-sm font-semibold uppercase tracking-wide text-emerald-900">Ruang B.301 · Lantai 3</p>
                        <h2 class="my-1 text-xl font-bold">Ruang Kuliah B.301</h2>
                        <p class="text-sm text-stone-600">Ruang Kuliah · Kapasitas 45 Kursi</p>
                    </div>
                    <span class="rounded px-2 py-1 text-sm font-semibold bg-emerald-100 text-emerald-900">Normal</span>
                </div>
                <h3 class="mt-5 text-sm font-medium">Fasilitas Tersedia</h3>
                <dl class="mt-1 divide-y text-sm sm:text-base">
                    <div class="flex justify-between gap-2 py-3">
                        <dt>Pendingin Ruangan</dt>
                        <dd class="text-sm font-semibold text-emerald-900">Baik</dd>
                    </div>
                    <div class="flex justify-between gap-2 py-3">
                        <dt>Proyektor</dt>
                        <dd class="text-sm font-semibold text-emerald-900">Baik</dd>
                    </div>
                    <div class="flex justify-between gap-2 py-3">
                        <dt>45 Kursi</dt>
                        <dd class="text-sm font-semibold text-emerald-900">Baik</dd>
                    </div>
                </dl>
                <div class="mt-4 rounded-md border bg-[#f2f4ef] p-4 text-sm">
                    <h3 class="mb-1 font-medium">Riwayat Perbaikan Terakhir</h3>
                    <p class="text-stone-600">Belum ada riwayat perbaikan.</p>
                </div>
            </div>
            <div x-show="room === 'B.302'">
                <div class="flex flex-wrap items-start justify-between gap-2 border-b pb-5">
                    <div>
                        <p class="font-mono text-sm font-semibold uppercase tracking-wide text-emerald-900">Ruang B.302 · Lantai 3</p>
                        <h2 class="my-1 text-xl font-bold">Ruang Kuliah B.302</h2>
                        <p class="text-sm text-stone-600">Ruang Kuliah · Kapasitas 50 Kursi</p>
                    </div>
                    <span class="rounded px-2 py-1 text-sm font-semibold bg-emerald-100 text-emerald-900">Normal</span>
                </div>
                <h3 class="mt-5 text-sm font-medium">Fasilitas Tersedia</h3>
                <dl class="mt-1 divide-y text-sm sm:text-base">
                    <div class="flex justify-between gap-2 py-3">
                        <dt>Pendingin Ruangan (2 Unit AC)</dt>
                        <dd class="text-sm font-semibold text-emerald-900">Baik</dd>
                    </div>
                    <div class="flex justify-between gap-2 py-3">
                        <dt>Proyektor &amp; Layar Otomatis</dt>
                        <dd class="text-sm font-semibold text-emerald-900">Baik</dd>
                    </div>
                    <div class="flex justify-between gap-2 py-3">
                        <dt>Pencahayaan &amp; Stopkontak</dt>
                        <dd class="text-sm font-semibold text-emerald-900">Baik</dd>
                    </div>
                </dl>
                <div class="mt-4 rounded-md border bg-[#f2f4ef] p-4 text-sm">
                    <h3 class="mb-1 font-medium">Riwayat Perbaikan Terakhir</h3>
                    <p class="text-stone-600">#LAP-2026-0049 (AC Tidak Dingin) telah diselesaikan pada 3 Des 2026 oleh Unit Sarana &amp; Prasarana.</p>
                </div>
            </div>
            <div x-show="room === 'B.303'" x-cloak>
                <div class="flex flex-wrap items-start justify-between gap-2 border-b pb-5">
                    <div>
                        <p class="font-mono text-sm font-semibold uppercase tracking-wide text-emerald-900">Ruang B.303 · Lantai 3</p>
                        <h2 class="my-1 text-xl font-bold">Lab Struktur & Material</h2>
                        <p class="text-sm text-stone-600">Lab Struktur & Material · Kapasitas 30 Kursi</p>
                    </div>
                    <span class="rounded px-2 py-1 text-sm font-semibold bg-amber-100 text-amber-800">Diproses</span>
                </div>
                <h3 class="mt-5 text-sm font-medium">Fasilitas Tersedia</h3>
                <dl class="mt-1 divide-y text-sm sm:text-base">
                    <div class="flex justify-between gap-2 py-3">
                        <dt>Meja Praktikum</dt>
                        <dd class="text-sm font-semibold text-emerald-900">Baik</dd>
                    </div>
                    <div class="flex justify-between gap-2 py-3">
                        <dt>Peralatan Uji</dt>
                        <dd class="text-sm font-semibold text-emerald-900">Baik</dd>
                    </div>
                    <div class="flex justify-between gap-2 py-3">
                        <dt>Pencahayaan</dt>
                        <dd class="text-sm font-semibold text-amber-800">Diproses</dd>
                    </div>
                </dl>
                <div class="mt-4 rounded-md border bg-[#f2f4ef] p-4 text-sm">
                    <h3 class="mb-1 font-medium">Status Laporan</h3>
                    <p class="text-stone-600">Perbaikan lampu laboratorium sedang diproses.</p>
                </div>
            </div>
            <div x-show="room === 'B.304'" x-cloak>
                <div class="flex flex-wrap items-start justify-between gap-2 border-b pb-5">
                    <div>
                        <p class="font-mono text-sm font-semibold uppercase tracking-wide text-emerald-900">Ruang B.304 · Lantai 3</p>
                        <h2 class="my-1 text-xl font-bold">Ruang Dosen Sipil</h2>
                        <p class="text-sm text-stone-600">Ruang Dosen Sipil · Kapasitas 12 Kursi</p>
                    </div>
                    <span class="rounded px-2 py-1 text-sm font-semibold bg-emerald-100 text-emerald-900">Normal</span>
                </div>
                <h3 class="mt-5 text-sm font-medium">Fasilitas Tersedia</h3>
                <dl class="mt-1 divide-y text-sm sm:text-base">
                    <div class="flex justify-between gap-2 py-3">
                        <dt>Pendingin Ruangan</dt>
                        <dd class="text-sm font-semibold text-emerald-900">Baik</dd>
                    </div>
                    <div class="flex justify-between gap-2 py-3">
                        <dt>Wi-Fi</dt>
                        <dd class="text-sm font-semibold text-emerald-900">Baik</dd>
                    </div>
                    <div class="flex justify-between gap-2 py-3">
                        <dt>Printer</dt>
                        <dd class="text-sm font-semibold text-emerald-900">Baik</dd>
                    </div>
                </dl>
                <div class="mt-4 rounded-md border bg-[#f2f4ef] p-4 text-sm">
                    <h3 class="mb-1 font-medium">Riwayat Perbaikan Terakhir</h3>
                    <p class="text-stone-600">Belum ada riwayat perbaikan.</p>
                </div>
            </div>
            <div x-show="room === 'B.305'" x-cloak>
                <div class="flex flex-wrap items-start justify-between gap-2 border-b pb-5">
                    <div>
                        <p class="font-mono text-sm font-semibold uppercase tracking-wide text-emerald-900">Ruang B.305 · Lantai 3</p>
                        <h2 class="my-1 text-xl font-bold">Ruang Seminar Kecil</h2>
                        <p class="text-sm text-stone-600">Ruang Seminar Kecil · Kapasitas 25 Kursi</p>
                    </div>
                    <span class="rounded px-2 py-1 text-sm font-semibold bg-emerald-100 text-emerald-900">Normal</span>
                </div>
                <h3 class="mt-5 text-sm font-medium">Fasilitas Tersedia</h3>
                <dl class="mt-1 divide-y text-sm sm:text-base">
                    <div class="flex justify-between gap-2 py-3">
                        <dt>Proyektor</dt>
                        <dd class="text-sm font-semibold text-emerald-900">Baik</dd>
                    </div>
                    <div class="flex justify-between gap-2 py-3">
                        <dt>Audio</dt>
                        <dd class="text-sm font-semibold text-emerald-900">Baik</dd>
                    </div>
                    <div class="flex justify-between gap-2 py-3">
                        <dt>Podium</dt>
                        <dd class="text-sm font-semibold text-emerald-900">Baik</dd>
                    </div>
                </dl>
                <div class="mt-4 rounded-md border bg-[#f2f4ef] p-4 text-sm">
                    <h3 class="mb-1 font-medium">Riwayat Perbaikan Terakhir</h3>
                    <p class="text-stone-600">Belum ada riwayat perbaikan.</p>
                </div>
            </div>
            <div x-show="room === 'WC-B3'" x-cloak>
                <div class="flex flex-wrap items-start justify-between gap-2 border-b pb-5">
                    <div>
                        <p class="font-mono text-sm font-semibold uppercase tracking-wide text-emerald-900">Ruang WC-B3 · Lantai 3</p>
                        <h2 class="my-1 text-xl font-bold">Toilet Sayap Timur</h2>
                        <p class="text-sm text-stone-600">Fasilitas Umum</p>
                    </div>
                    <span class="rounded px-2 py-1 text-sm font-semibold bg-red-100 text-red-700">Keluhan Baru</span>
                </div>
                <h3 class="mt-5 text-sm font-medium">Fasilitas Tersedia</h3>
                <dl class="mt-1 divide-y text-sm sm:text-base">
                    <div class="flex justify-between gap-2 py-3">
                        <dt>Wastafel</dt>
                        <dd class="text-sm font-semibold text-emerald-900">Baik</dd>
                    </div>
                    <div class="flex justify-between gap-2 py-3">
                        <dt>Pencahayaan</dt>
                        <dd class="text-sm font-semibold text-emerald-900">Baik</dd>
                    </div>
                    <div class="flex justify-between gap-2 py-3">
                        <dt>Keran Air</dt>
                        <dd class="text-sm font-semibold text-red-700">Keluhan Baru</dd>
                    </div>
                </dl>
                <div class="mt-4 rounded-md border bg-[#f2f4ef] p-4 text-sm">
                    <h3 class="mb-1 font-medium">Status Laporan</h3>
                    <p class="text-stone-600">Laporan keran bocor menunggu respons pengelola.</p>
                </div>
            </div>
            <button type="button" disabled title="Formulir laporan belum terhubung" class="mt-6 flex w-full items-center justify-center gap-2 rounded-md bg-[#00452f] px-2 py-3 text-sm font-medium text-white sm:text-base">
                <svg class="h-5 w-5" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" fill="none" aria-hidden="true">
                    <path d="M12 3 2 21h20L12 3Zm0 6v5m0 2v2"/>
                </svg>
                Laporkan Fasilitas Ruangan Ini
            </button>
            <button type="button" class="mt-2 min-h-[44px] w-full text-sm font-semibold text-emerald-900 lg:hidden"
                x-on:click="$root.querySelector('[aria-pressed=true]').focus()">
                Kembali ke denah
            </button>
        </aside>
    </div>
</main>
@endsection
