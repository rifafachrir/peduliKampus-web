@extends('layouts.layout')

@section('title', 'Dashboard Tindak Lanjut Pengelola Kampus')
@section('active', 'pengelola-laporan')

@section('content')
<main class="w-full max-w-7xl mx-auto px-4 py-8 sm:px-6">
    @include('pengelola._flash')

    <div class="mb-8">
        <h1 class="text-[28px] font-bold text-gray-900 mb-1.5 leading-tight">Dashboard Tindak Lanjut Pengelola Kampus</h1>
        <p class="text-gray-600 text-sm leading-relaxed">Tinjau laporan masuk, perbarui status penanganan (Diproses, Selesai, atau Ditolak), dan unggah foto bukti perbaikan.</p>
    </div>

    @if ($ringkasan['mendekati'] > 0)
        <div class="mb-6 flex flex-wrap items-center gap-3 rounded-lg border border-orange-200 bg-[#fff7ed] p-4 text-orange-800">
            <svg aria-hidden="true" class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            <p class="min-w-0 flex-1 text-sm">
                <strong>Pengingat Batas 7 Hari:</strong>
                {{ $ringkasan['mendekati'] }} laporan fasilitas belum mendapat respons awal dan akan melewati tenggat dalam 24 jam.
            </p>
            <a href="{{ route('pengelola.laporan.index', ['prioritas' => 1]) }}"
                class="rounded-md bg-[#1a4731] px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-[#123422]">
                Tampilkan Prioritas
            </a>
        </div>
    @endif

    <section class="grid grid-cols-1 gap-4 mb-6 sm:grid-cols-2 lg:grid-cols-4" aria-label="Ringkasan laporan">
        <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm flex justify-between items-center gap-3">
            <div>
                <p class="text-sm text-gray-600 mb-1">Laporan Masuk</p>
                <p class="text-3xl font-bold text-gray-900">{{ $ringkasan['masuk'] }}</p>
            </div>
            <div class="bg-[#f0fdf4] text-green-700 p-2.5 rounded-md">
                <svg aria-hidden="true" class="size-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm flex justify-between items-center gap-3">
            <div>
                <p class="text-sm text-gray-600 mb-1">Mendekati Batas 7 Hari</p>
                <p class="text-3xl font-bold text-gray-900">{{ $ringkasan['mendekati'] }}</p>
            </div>
            <div class="bg-[#fef2f2] text-red-700 p-2.5 rounded-md">
                <svg aria-hidden="true" class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/></svg>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm flex justify-between items-center gap-3">
            <div>
                <p class="text-sm text-gray-600 mb-1">Sedang Diproses</p>
                <p class="text-3xl font-bold text-gray-900">{{ $ringkasan['diproses'] }}</p>
            </div>
            <div class="bg-[#fff7ed] text-orange-600 p-2.5 rounded-md">
                <svg aria-hidden="true" class="size-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm flex justify-between items-center gap-3">
            <div>
                <p class="text-sm text-gray-600 mb-1">Selesai Bulan Ini</p>
                <p class="text-3xl font-bold text-gray-900">{{ $ringkasan['selesai'] }}</p>
            </div>
            <div class="bg-[#f0fdf4] text-[#1a4731] p-2.5 rounded-md">
                <svg aria-hidden="true" class="size-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
    </section>

    <form action="{{ route('pengelola.laporan.index') }}" method="GET" class="bg-white border border-gray-200 rounded-lg p-4 sm:p-5 mb-6 shadow-sm">
        <div class="flex flex-wrap gap-2 sm:flex-nowrap">
            <div class="relative w-full sm:flex-1">
                <label for="cari-laporan" class="sr-only">Cari laporan</label>
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <svg aria-hidden="true" class="size-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input id="cari-laporan" type="search" name="q" value="{{ request('q') }}"
                    placeholder="Cari tiket, lokasi, atau keluhan..."
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full pl-10 p-2.5">
            </div>

            <button type="submit" class="bg-[#1a4731] hover:bg-[#123422] text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
                Cari
            </button>
            <a href="{{ route('pengelola.laporan.index') }}" class="flex items-center justify-center rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Reset
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
            <div>
                <label for="ruangan" class="block text-xs font-semibold text-gray-700 mb-1.5">Ruangan</label>
                <select id="ruangan" name="ruangan" onchange="this.form.submit()"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full p-2.5">
                    <option value="">Semua Ruangan</option>
                    @foreach ($daftarRuangan as $ruang)
                        <option value="{{ $ruang }}" @selected(request('ruangan') === $ruang)>{{ $ruang }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="jenis-fasilitas" class="block text-xs font-semibold text-gray-700 mb-1.5">Fasilitas</label>
                <select id="jenis-fasilitas" name="jenis_fasilitas" onchange="this.form.submit()"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full p-2.5">
                    <option value="">Semua Fasilitas</option>
                    @foreach ($jenisFasilitas as $jenis)
                        <option value="{{ $jenis }}" @selected(request('jenis_fasilitas') === $jenis)>{{ $jenis }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="status" class="block text-xs font-semibold text-gray-700 mb-1.5">Status Laporan</label>
                <select id="status" name="status" onchange="this.form.submit()"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full p-2.5">
                    <option value="">Semua Status</option>
                    @foreach (['Menunggu', 'Diproses', 'Selesai', 'Ditolak'] as $nilai)
                        <option value="{{ $nilai }}" @selected(request('status') === $nilai)>{{ $nilai }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </form>

    <section class="space-y-6" aria-label="Daftar laporan">
        @forelse ($laporans as $laporan)
            @php
                $badge = match($laporan->status) {
                    'Selesai' => 'bg-[#f0fdf4] text-green-700',
                    'Diproses' => 'bg-[#fff7ed] text-orange-700',
                    'Ditolak' => 'bg-[#fef2f2] text-red-700',
                    default => 'bg-gray-100 text-gray-700',
                };
            @endphp

            <article class="bg-white border border-gray-200 rounded-lg p-5 shadow-sm">
                <div class="flex flex-wrap justify-between items-start gap-2 mb-2">
                    <div class="flex flex-wrap items-center gap-2 text-xs text-gray-500 font-medium">
                        <span class="text-gray-900">#{{ $laporan->kode_laporan }}</span>
                        <span class="text-[8px]">&bull;</span>
                        <span>{{ $laporan->created_at->translatedFormat('d M Y') }}</span>
                    </div>

                    <span class="{{ $badge }} text-xs font-semibold px-2.5 py-1 rounded-full flex items-center gap-1.5">
                        <span class="size-1.5 rounded-full bg-current"></span> {{ $laporan->status }}
                    </span>
                </div>

                <h2 class="text-lg font-bold text-gray-900 mb-1">
                    <a href="{{ route('pengelola.laporan.show', $laporan) }}" class="hover:text-[#1a4731] transition-colors">
                        {{ $laporan->judul }}
                    </a>
                </h2>
                <p class="text-xs text-gray-500 mb-3">
                    {{ $laporan->gedung }} &bull; {{ $laporan->ruangan }} &bull; {{ $laporan->jenis_fasilitas }}
                    @if ($laporan->nama_pelapor)
                        &bull; Pelapor: {{ $laporan->nama_pelapor }}
                    @endif
                </p>
                <p class="text-sm text-gray-700 mb-4">{{ $laporan->deskripsi }}</p>

                <div class="border-t border-gray-100 pt-3 flex flex-wrap justify-between items-center gap-3">
                    <p class="flex items-center gap-1.5 text-xs {{ $laporan->sisa_batas_kritis ? 'font-semibold text-red-700' : ($laporan->status === 'Selesai' ? 'text-green-700' : 'text-gray-600') }}">
                        <svg aria-hidden="true" class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/></svg>
                        Batas 7 Hari: {{ $laporan->sisa_batas_label }}
                    </p>
                    <a href="{{ route('pengelola.laporan.show', $laporan) }}" class="text-xs font-medium text-[#1a4731] hover:underline">
                        Lihat Detail &rarr;
                    </a>
                </div>
            </article>
        @empty
            <div class="bg-white border border-gray-200 rounded-lg p-10 text-center text-gray-500">
                Tidak ada laporan yang cocok. Ubah kata kunci atau status untuk melihat laporan lain.
            </div>
        @endforelse
    </section>

    <div class="mt-8 mb-4">
        {{ $laporans->links() }}
    </div>
</main>
@endsection
