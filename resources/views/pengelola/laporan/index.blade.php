<x-app-layout>
<main class="mx-auto max-w-7xl px-6 py-8">
    @include('pengelola._flash')

    {{-- Pengingat batas 7 hari --}}
    @if ($ringkasan['mendekati'] > 0)
        <div class="mb-8 flex flex-wrap items-center gap-3 rounded-xl border border-amber-800/20 bg-orange-100 px-5 py-4">
            <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            <p class="text-sm">
                <strong>Pengingat Batas 7 Hari:</strong>
                {{ $ringkasan['mendekati'] }} laporan fasilitas belum mendapat respons awal dan akan melewati tenggat dalam 24 jam.
            </p>
            <a href="{{ route('pengelola.laporan.index', ['prioritas' => 1]) }}"
               class="ml-auto rounded-lg bg-amber-800 px-4 py-2 text-sm font-bold text-white hover:opacity-90 focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-amber-800">
                Tampilkan Prioritas
            </a>
        </div>
    @endif

    <h1 class="text-3xl font-extrabold tracking-tight">Dashboard Tindak Lanjut Pengelola Kampus</h1>
    <p class="mt-1 text-stone-600">Tinjau laporan masuk, perbarui status penanganan (Diproses, Selesai, atau Ditolak), dan unggah foto bukti perbaikan.</p>

    {{-- Ringkasan --}}
    <section class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4" aria-label="Ringkasan laporan">
        @php
            $kartu = [
                ['Laporan Masuk', $ringkasan['masuk'], 'text-emerald-900'],
                ['Mendekati Batas 7 Hari', $ringkasan['mendekati'], 'text-red-700'],
                ['Sedang Diproses', $ringkasan['diproses'], 'text-amber-800'],
                ['Selesai Bulan Ini', $ringkasan['selesai'], 'text-emerald-900'],
            ];
        @endphp
        @foreach ($kartu as [$label, $angka, $warna])
            <div class="rounded-xl border border-stone-300 bg-white p-5">
                <p class="text-sm font-semibold">{{ $label }}</p>
                <p class="mt-2 text-4xl font-extrabold {{ $warna }}">{{ $angka }}</p>
            </div>
        @endforeach
    </section>

    {{-- Pencarian & filter --}}
    

{{-- Pencarian & filter --}}
<form method="GET" class="mt-8 flex flex-wrap gap-3 rounded-xl border border-stone-300 bg-white p-4">

    {{-- Pencarian --}}
    <label class="relative min-w-64 flex-1">
        <span class="sr-only">Cari laporan</span>
        <svg class="absolute left-3 top-1/2 size-5 -translate-y-1/2 text-stone-600"
             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="7"/>
            <path d="m20 20-3.5-3.5"/>
        </svg>

        <input type="search" name="q" value="{{ request('q') }}"
               placeholder="Cari tiket, lokasi, keluhan, atau pelapor..."
               class="w-full rounded-lg border border-stone-300 bg-stone-100 py-3 pl-10 pr-3 text-sm focus:border-emerald-900 focus:ring-2 focus:ring-emerald-900/30">
    </label>

    {{-- Filter jenis fasilitas --}}
    <label>
        <span class="sr-only">Filter jenis fasilitas</span>
        <select name="jenis_fasilitas" onchange="this.form.submit()"
                class="w-56 rounded-lg border border-stone-300 bg-stone-100 px-3 py-3 text-sm">
            <option value="">Semua Fasilitas</option>

            @foreach ($jenisFasilitas as $jenis)
                <option value="{{ $jenis }}"
                    @selected(request('jenis_fasilitas') === $jenis)>
                    {{ $jenis }}
                </option>
            @endforeach
        </select>
    </label>

    {{-- Filter ruangan --}}
    <label>
        <span class="sr-only">Filter ruangan</span>
        <select name="ruangan" onchange="this.form.submit()"
                class="w-56 rounded-lg border border-stone-300 bg-stone-100 px-3 py-3 text-sm">
            <option value="">Semua Ruangan</option>

            @foreach ($daftarRuangan as $ruang)
                <option value="{{ $ruang }}"
                    @selected(request('ruangan') === $ruang)>
                    {{ $ruang }}
                </option>
            @endforeach
        </select>
    </label>

    {{-- Filter status --}}
    <label>
        <span class="sr-only">Filter status</span>
        <select name="status" onchange="this.form.submit()"
                class="w-56 rounded-lg border border-stone-300 bg-stone-100 px-3 py-3 text-sm">
            <option value="">Semua Status</option>

            @foreach (['Menunggu', 'Diproses', 'Selesai', 'Ditolak'] as $nilai)
                <option value="{{ $nilai }}"
                    @selected(request('status') === $nilai)>
                    {{ $nilai }}
                </option>
            @endforeach
        </select>
    </label>

    {{-- Tombol cari --}}
    <button type="submit"
            class="rounded-lg bg-emerald-900 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-800">
        Cari
    </button>

    {{-- Reset --}}
    <a href="{{ route('pengelola.laporan.index') }}"
       class="rounded-lg border border-stone-300 px-5 py-3 text-sm font-semibold text-stone-700 hover:bg-stone-100">
        Reset
    </a>

</form>


    {{-- Tabel laporan --}}
    <section class="mt-6 overflow-hidden rounded-xl border border-stone-300 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[48rem] text-left text-sm">
                <thead class="bg-stone-100 text-stone-600">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Tiket</th>
                        <th class="px-6 py-4 font-semibold">Lokasi &amp; Keluhan</th>
                        <th class="px-6 py-4 font-semibold">Batas 7 Hari</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-300">
                    @forelse ($laporans as $laporan)
                        @php
                            $badge = [
                                'Menunggu' => 'bg-stone-100 text-stone-600 border border-stone-300',
                                'Diproses' => 'bg-orange-100 text-amber-800',
                                'Selesai'  => 'bg-emerald-100 text-emerald-900',
                                'Ditolak'  => 'bg-red-100 text-red-700',
                            ][$laporan->status];
                        @endphp
                        <tr class="hover:bg-stone-50">
                            <td class="px-6 py-5 font-mono text-xs">#{{ $laporan->kode_laporan }}</td>
                            <td class="px-6 py-5">
                                <a href="{{ route('pengelola.laporan.show', $laporan) }}"
                                   class="text-base font-bold hover:underline focus-visible:underline">{{ $laporan->judul }}</a>
                                <p class="mt-0.5 text-stone-600">{{ $laporan->lokasi_lengkap }}@if ($laporan->nama_pelapor) &bull; Pelapor: {{ $laporan->nama_pelapor }}@endif</p>
                            </td>
                            <td class="px-6 py-5 font-mono text-xs {{ $laporan->sisa_batas_kritis ? 'font-medium text-red-700' : ($laporan->status === 'Selesai' ? 'text-emerald-900' : 'text-stone-600') }}">
                                {{ $laporan->sisa_batas_label }}
                            </td>
                            <td class="px-6 py-5">
                                <span class="inline-block rounded-md px-3 py-1.5 text-xs font-bold {{ $badge }}">{{ $laporan->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-stone-600">
                                Tidak ada laporan yang cocok. Ubah kata kunci atau status untuk melihat laporan lain.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-stone-300 px-6 py-4">
            <p class="text-sm text-stone-600">{{ $laporans->count() }} laporan ditampilkan</p>
            @if ($laporans->hasPages())
                <div class="flex items-center gap-2 text-sm font-semibold">
                    @if ($laporans->onFirstPage())
                        <span class="rounded-lg border border-stone-300 bg-stone-100 px-4 py-2 text-stone-600">&lsaquo; Sebelumnya</span>
                    @else
                        <a href="{{ $laporans->previousPageUrl() }}" class="rounded-lg border border-stone-300 px-4 py-2 hover:bg-stone-100">&lsaquo; Sebelumnya</a>
                    @endif

                    @foreach ($laporans->getUrlRange(1, $laporans->lastPage()) as $halaman => $url)
                        <a href="{{ $url }}"
                           class="grid size-10 place-items-center rounded-lg border {{ $halaman === $laporans->currentPage() ? 'border-emerald-900 bg-emerald-900 text-white' : 'border-stone-300 hover:bg-stone-100' }}"
                           @if ($halaman === $laporans->currentPage()) aria-current="page" @endif>{{ $halaman }}</a>
                    @endforeach

                    @if ($laporans->hasMorePages())
                        <a href="{{ $laporans->nextPageUrl() }}" class="rounded-lg border border-stone-300 px-4 py-2 text-emerald-900 hover:bg-stone-100">Berikutnya &rsaquo;</a>
                    @else
                        <span class="rounded-lg border border-stone-300 bg-stone-100 px-4 py-2 text-stone-600">Berikutnya &rsaquo;</span>
                    @endif
                </div>
            @endif
        </div>
    </section>
</main>
</x-app-layout>
