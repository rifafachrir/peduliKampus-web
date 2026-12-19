@extends('layouts.layout')

@section('title', 'Detail Laporan Pengelola')
@section('active', 'pengelola-laporan')

@section('content')
@php
    $sedangDitinjau = $permintaanAktif !== null;

    $statusAwal = old(
        'status',
        ($laporan->status === 'Menunggu' || $sedangDitinjau)
            ? 'Diproses'
            : $laporan->status
    );

    $kelas = 'block w-full rounded-md border bg-white p-3 text-sm text-gray-900 focus:border-[#1a4731] focus:ring-[#1a4731]';

    $badge = match($laporan->status) {
        'Selesai' => 'bg-[#f0fdf4] text-green-700',
        'Diproses' => 'bg-[#fff7ed] text-orange-700',
        'Ditolak' => 'bg-[#fef2f2] text-red-700',
        default => 'bg-gray-100 text-gray-700',
    };

    $bolehMerespons = (
        !$laporan->sudah_ditutup || $sedangDitinjau
    ) && (
        !$sedangDitinjau || $sisaResponsPeninjauanUlang > 0
    );
@endphp
<main class="w-full max-w-4xl mx-auto px-4 py-8 sm:px-6">
    @include('pengelola._flash')

    <div class="mb-6">
        <nav class="mb-2 text-sm text-gray-500" aria-label="Breadcrumb">
            <a href="{{ route('pengelola.laporan.index') }}" class="hover:text-[#1a4731] transition-colors">
                Antrean Laporan
            </a>
            <span class="mx-1">/</span>
            <span class="font-medium text-gray-900" aria-current="page">Detail Laporan</span>
        </nav>
        <h1 class="text-3xl font-bold text-gray-900">Detail Laporan Pengelola</h1>
    </div>

    <article class="bg-white border border-gray-200 rounded-lg p-5 sm:p-8 shadow-sm">

        {{-- INFORMASI LAPORAN --}}
        <div class="flex flex-wrap justify-between items-start gap-2 mb-3">
            <p class="text-xs text-gray-500 font-medium">#{{ $laporan->kode_laporan }}</p>
            <span class="{{ $badge }} text-xs font-semibold px-3 py-1.5 rounded-md flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-current"></span> {{ $laporan->status }}
            </span>
        </div>

        <h2 class="text-2xl font-bold text-gray-900 mb-2">
            {{ $laporan->judul }}
        </h2>

        <p class="mb-6 flex flex-wrap items-center gap-2 text-sm text-gray-500">
            <span>{{ $laporan->gedung }}</span>
            <span class="text-[8px]">&bull;</span>
            <span>{{ $laporan->ruangan }}</span>
            <span class="text-[8px]">&bull;</span>
            <span>{{ $laporan->jenis_fasilitas }}</span>
            @if ($laporan->nama_pelapor)
                <span class="text-[8px]">&bull;</span>
                <span>Pelapor: {{ $laporan->nama_pelapor }}</span>
            @endif
        </p>

        <hr class="my-6 border-gray-200">

        {{-- KELUHAN AWAL --}}
        <div class="mb-6">
            <h3 class="text-sm font-semibold text-gray-800 mb-3">Deskripsi Keluhan</h3>
            <p class="text-sm text-gray-700 leading-relaxed">{{ $laporan->deskripsi }}</p>
            <p class="text-xs text-gray-500 mt-2">
                Dilaporkan pada {{ $laporan->created_at->translatedFormat('d F Y, H:i') }}
            </p>
        </div>

        <div class="mb-6">
            <h3 class="text-sm font-semibold text-gray-800 mb-3">Foto Kondisi</h3>
            @if ($laporan->foto)
                <img src="{{ asset('storage/' . $laporan->foto) }}"
                     alt="Lampiran dari pelapor"
                     class="rounded-lg max-h-80 max-w-full border border-gray-200 object-contain">
            @else
                <p class="rounded-md border border-gray-200 bg-gray-50 p-4 text-sm text-gray-500">Pratinjau lampiran belum tersedia</p>
            @endif
        </div>

        {{-- PERMINTAAN PENINJAUAN ULANG --}}
        @if ($permintaanAktif)
            <hr class="my-6 border-gray-200">

            <div class="rounded-lg border border-amber-300 bg-amber-50 p-5">
                <h3 class="font-bold text-amber-900">
                    Permintaan Peninjauan Ulang
                </h3>

                <p class="mt-2 text-sm text-gray-700">
                    Pelapor meminta pemeriksaan kembali atas laporan
                    yang sebelumnya telah ditangani.
                </p>

                <p class="mt-4 text-xs font-bold text-gray-700">
                    Alasan Peninjauan Ulang
                </p>

                <p class="mt-1 text-sm text-gray-800">
                    {{ $permintaanAktif->alasan }}
                </p>

                @if ($permintaanAktif->foto_bukti_path)
                    <p class="mt-4 text-xs font-bold text-gray-700">
                        Foto Bukti dari Pelapor
                    </p>

                    <img
                        src="{{ asset('storage/' . $permintaanAktif->foto_bukti_path) }}"
                        alt="Foto bukti peninjauan ulang"
                        class="mt-2 max-h-64 max-w-full object-contain rounded-lg border border-gray-200"
                    >
                @endif
            </div>

            <div class="mt-4 rounded-lg bg-gray-50 p-4">
                <p class="text-sm font-bold">
                    Kesempatan Respons Peninjauan Ulang
                </p>

                <p class="mt-1 text-sm text-gray-700">
                    {{ $jumlahResponsPeninjauanUlang }} dari 2 respons telah digunakan.
                </p>

                <p class="mt-1 text-sm font-semibold text-[#1a4731]">
                    Sisa kesempatan:
                    {{ $sisaResponsPeninjauanUlang }} respons
                </p>
            </div>
        @endif

        {{-- STATUS LAPORAN YANG SUDAH DITUTUP --}}
        @if ($laporan->sudah_ditutup && !$sedangDitinjau)
            <hr class="my-6 border-gray-200">

            @php
                $akhir = $laporan->tindakLanjuts->first();
            @endphp

            <div class="rounded-lg bg-gray-50 p-5">
                <p class="text-sm font-bold">
                    Laporan ini {{ strtolower($laporan->status) }}
                    pada
                    {{ ($laporan->selesai_pada ?? $laporan->updated_at)->translatedFormat('j M Y') }}.
                </p>

                @if ($akhir)
                    <p class="mt-2 text-sm">{{ $akhir->catatan }}</p>

                    @if ($akhir->foto_bukti_path)
                        <img
                            src="{{ asset('storage/' . $akhir->foto_bukti_path) }}"
                            alt="Foto bukti perbaikan"
                            class="mt-4 max-h-64 max-w-full object-contain rounded-lg border border-gray-200"
                        >
                    @endif
                @endif
            </div>
        @endif

        {{-- FORM RESPONS PENGELOLA --}}
        @if ($bolehMerespons)
            <form
                method="POST"
                action="{{ route('pengelola.laporan.update', $laporan) }}"
                enctype="multipart/form-data"
                id="form-tindak-lanjut"
                class="my-6 rounded-lg border border-gray-200 bg-[#f8f9fa] p-4 sm:p-5"
                novalidate
            >
                @csrf
                @method('PUT')

                <h3 class="mb-5 text-sm font-bold text-[#1a4731]">Respons Pengelola Kampus</h3>

                <div>
                    <label for="status" class="block text-sm font-semibold text-gray-800">
                        Perbarui Status Penanganan *
                    </label>

                    <select
                        id="status"
                        name="status"
                        class="mt-2 {{ $kelas }} {{ $errors->has('status') ? 'border-red-700' : 'border-gray-300' }}"
                    >
                        <option value="Diproses" @selected($statusAwal === 'Diproses')>
                            Diproses (Dalam Pengerjaan)
                        </option>

                        <option value="Selesai" @selected($statusAwal === 'Selesai')>
                            Selesai
                        </option>

                        <option value="Ditolak" @selected($statusAwal === 'Ditolak')>
                            Ditolak
                        </option>
                    </select>

                    @error('status')
                        <p class="mt-1 text-xs font-semibold text-red-700">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="mt-5">
                    <label for="catatan" class="block text-sm font-semibold text-gray-800">
                        Catatan Tindak Lanjut / Alasan Penolakan *
                    </label>

                    <textarea
                        id="catatan"
                        name="catatan"
                        rows="3"
                        class="mt-2 {{ $kelas }} {{ $errors->has('catatan') ? 'border-red-700' : 'border-gray-300' }}"
                    >{{ old('catatan') }}</textarea>

                    @error('catatan')
                        <p class="mt-1 text-xs font-semibold text-red-700">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- FOTO BUKTI --}}
                <div
                    id="blok-foto"
                    class="mt-5 {{ $statusAwal === 'Selesai' ? '' : 'hidden' }}"
                >
                    <p class="text-sm font-semibold text-gray-800">
                        Foto Bukti Perbaikan *
                    </p>

                    <div class="mt-2 flex flex-wrap items-center gap-3 rounded-md border border-dashed border-gray-300 bg-white px-4 py-3">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold">
                                Unggah Foto Bukti
                            </p>

                            <p id="nama-file" class="truncate text-xs text-gray-600">
                                JPG atau PNG, maks. 5 MB
                            </p>
                        </div>

                        <label
                            for="foto_bukti"
                            class="cursor-pointer rounded-md border border-gray-300 bg-white px-3.5 py-2 text-xs font-semibold text-[#1a4731] hover:bg-gray-50 focus-within:ring-2 focus-within:ring-[#1a4731]"
                        >
                            Pilih File

                            <input
                                id="foto_bukti"
                                type="file"
                                name="foto_bukti"
                                accept="image/png,image/jpeg"
                                class="sr-only"
                            >
                        </label>
                    </div>

                    @error('foto_bukti')
                        <p class="mt-1 text-xs font-semibold text-red-700">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="mt-6 flex justify-end">
                    <button
                        type="submit"
                        class="rounded-md bg-[#1a4731] px-6 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#123422] shadow-sm focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-[#1a4731]"
                    >
                        Kirim Respons &amp; Simpan
                    </button>
                </div>
            </form>

        @elseif ($sedangDitinjau && $sisaResponsPeninjauanUlang <= 0)
            <div class="mt-6 rounded-lg border border-red-300 bg-red-50 p-5">
                <p class="font-bold text-red-800">
                    Kesempatan Respons Habis
                </p>

                <p class="mt-1 text-sm text-red-700">
                    Pengelola telah menggunakan seluruh 2 kesempatan
                    respons peninjauan ulang untuk laporan ini.
                </p>
            </div>
        @endif

        {{-- RIWAYAT TINDAK LANJUT --}}
        <hr class="my-6 border-gray-200">

        <h3 class="text-lg font-bold text-gray-900">Riwayat Tindak Lanjut</h3>

        @forelse ($laporan->tindakLanjuts as $tindakLanjut)
            <div class="mt-3 rounded-md border border-gray-200 bg-gray-50 p-4">
                <div class="flex flex-wrap justify-between gap-2">
                    <p class="text-sm font-semibold text-gray-800">
                        {{ ucfirst($tindakLanjut->tipe ?? 'pengelola') }}
                    </p>

                    <p class="text-xs text-gray-500">
                        {{ $tindakLanjut->created_at->translatedFormat('j M Y, H:i') }}
                    </p>
                </div>

                <p class="mt-2 text-sm text-gray-700 leading-relaxed">
                    {{ $tindakLanjut->catatan }}
                </p>

                @if ($tindakLanjut->foto_bukti_path)
                    <img
                        src="{{ asset('storage/' . $tindakLanjut->foto_bukti_path) }}"
                        alt="Lampiran tindak lanjut"
                        class="mt-3 max-h-48 max-w-full object-contain rounded-lg border border-gray-200"
                    >
                @endif
            </div>
        @empty
            <p class="mt-3 text-sm text-gray-500">
                Belum ada riwayat tindak lanjut.
            </p>
        @endforelse

    </article>
</main>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const status = document.getElementById('status');
        const blokFoto = document.getElementById('blok-foto');
        const inputFoto = document.getElementById('foto_bukti');
        const namaFile = document.getElementById('nama-file');

        if (!status || !blokFoto || !inputFoto) return;

        status.addEventListener('change', () => {
            const selesai = status.value === 'Selesai';

            blokFoto.classList.toggle('hidden', !selesai);

            if (!selesai) {
                inputFoto.value = '';
                namaFile.textContent = 'JPG atau PNG, maks. 5 MB';
            }
        });

        inputFoto.addEventListener('change', () => {
            namaFile.textContent =
                inputFoto.files[0]?.name ?? 'JPG atau PNG, maks. 5 MB';
        });
    });
</script>

@endsection
