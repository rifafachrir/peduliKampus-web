
<x-app-layout>
@php
    $sedangDitinjau = $permintaanAktif !== null;

    $statusAwal = old(
        'status',
        ($laporan->status === 'Menunggu' || $sedangDitinjau)
            ? 'Diproses'
            : $laporan->status
    );

    $kelas = 'w-full rounded-lg border bg-stone-100 px-3.5 py-3 text-sm focus:border-emerald-900 focus:ring-2 focus:ring-emerald-900/30';

    $bolehMerespons = (
        !$laporan->sudah_ditutup || $sedangDitinjau
    ) && (
        !$sedangDitinjau || $sisaResponsPeninjauanUlang > 0
    );
@endphp
<main class="mx-auto max-w-4xl px-6 py-8">
    @include('pengelola._flash')

    <nav class="text-sm text-stone-600" aria-label="Breadcrumb">
        <a href="{{ route('pengelola.laporan.index') }}"
           class="font-semibold text-emerald-900 hover:underline">
            Antrean Laporan
        </a>
        <span class="mx-2">/</span>
        <span>Detail Laporan</span>
    </nav>

    <h1 class="mt-3 text-3xl font-extrabold tracking-tight">
        Detail Laporan Pengelola
    </h1>

    <article class="mt-6 rounded-xl border border-stone-300 bg-white p-8">

        {{-- INFORMASI LAPORAN --}}
        <p class="font-mono text-xs">
            #{{ $laporan->kode_laporan }}
            &bull; Masuk {{ $laporan->created_at->translatedFormat('j M Y') }}
        </p>

        <h2 class="mt-1 text-2xl font-extrabold">
            {{ $laporan->judul }}
        </h2>

        <p class="mt-1 text-xs text-stone-600">
            {{ $laporan->lokasi_lengkap }}
            &bull; {{ $laporan->jenis_fasilitas }}
            @if ($laporan->nama_pelapor)
                &bull; Pelapor: {{ $laporan->nama_pelapor }}
            @endif
        </p>

        <hr class="my-6 border-stone-300">

        {{-- KELUHAN AWAL --}}
        <h3 class="text-xs font-semibold">
            Keluhan &amp; Lampiran Pelapor
        </h3>

        <p class="mt-2">{{ $laporan->deskripsi }}</p>

        <div class="mt-4 grid h-36 place-items-center overflow-hidden rounded-lg border border-stone-300 text-sm text-stone-600">
            @if ($laporan->foto)
                <img src="{{ asset('storage/' . $laporan->foto) }}"
                     alt="Lampiran dari pelapor"
                     class="h-full w-full object-contain">
            @else
                Pratinjau lampiran belum tersedia
            @endif
        </div>

        {{-- PERMINTAAN PENINJAUAN ULANG --}}
        @if ($permintaanAktif)
            <hr class="my-6 border-stone-300">

            <div class="rounded-lg border border-amber-300 bg-amber-50 p-5">
                <h3 class="font-bold text-amber-900">
                    Permintaan Peninjauan Ulang
                </h3>

                <p class="mt-2 text-sm text-stone-700">
                    Pelapor meminta pemeriksaan kembali atas laporan
                    yang sebelumnya telah ditangani.
                </p>

                <p class="mt-4 text-xs font-bold text-stone-700">
                    Alasan Peninjauan Ulang
                </p>

                <p class="mt-1 text-sm text-stone-800">
                    {{ $permintaanAktif->alasan }}
                </p>

                @if ($permintaanAktif->foto_bukti_path)
                    <p class="mt-4 text-xs font-bold text-stone-700">
                        Foto Bukti dari Pelapor
                    </p>

                    <img
                        src="{{ asset('storage/' . $permintaanAktif->foto_bukti_path) }}"
                        alt="Foto bukti peninjauan ulang"
                        class="mt-2 max-h-64 rounded-lg border border-stone-300"
                    >
                @endif
            </div>

            <div class="mt-4 rounded-lg bg-stone-100 p-4">
                <p class="text-sm font-bold">
                    Kesempatan Respons Peninjauan Ulang
                </p>

                <p class="mt-1 text-sm text-stone-700">
                    {{ $jumlahResponsPeninjauanUlang }} dari 2 respons telah digunakan.
                </p>

                <p class="mt-1 text-sm font-semibold text-emerald-900">
                    Sisa kesempatan:
                    {{ $sisaResponsPeninjauanUlang }} respons
                </p>
            </div>
        @endif

        {{-- STATUS LAPORAN YANG SUDAH DITUTUP --}}
        @if ($laporan->sudah_ditutup && !$sedangDitinjau)
            <hr class="my-6 border-stone-300">

            @php
                $akhir = $laporan->tindakLanjuts->first();
            @endphp

            <div class="rounded-lg bg-stone-100 p-5">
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
                            class="mt-4 max-h-64 rounded-lg border border-stone-300"
                        >
                    @endif
                @endif
            </div>
        @endif

        {{-- FORM RESPONS PENGELOLA --}}
        @if ($bolehMerespons)
            <hr class="my-6 border-stone-300">

            <form
                method="POST"
                action="{{ route('pengelola.laporan.update', $laporan) }}"
                enctype="multipart/form-data"
                id="form-tindak-lanjut"
                novalidate
            >
                @csrf
                @method('PUT')

                <div>
                    <label for="status" class="text-xs font-bold">
                        Perbarui Status Penanganan *
                    </label>

                    <select
                        id="status"
                        name="status"
                        class="mt-2 {{ $kelas }} {{ $errors->has('status') ? 'border-red-700' : 'border-stone-300' }}"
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
                    <label for="catatan" class="text-xs font-bold">
                        Catatan Tindak Lanjut / Alasan Penolakan *
                    </label>

                    <textarea
                        id="catatan"
                        name="catatan"
                        rows="2"
                        class="mt-2 {{ $kelas }} {{ $errors->has('catatan') ? 'border-red-700' : 'border-stone-300' }}"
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
                    <p class="text-xs font-bold">
                        Foto Bukti Perbaikan *
                    </p>

                    <div class="mt-2 flex items-center gap-3 rounded-lg border border-dashed border-emerald-900/40 bg-stone-100 px-4 py-3">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold">
                                Unggah Foto Bukti
                            </p>

                            <p id="nama-file" class="truncate text-xs text-stone-600">
                                JPG atau PNG, maks. 5 MB
                            </p>
                        </div>

                        <label
                            for="foto_bukti"
                            class="cursor-pointer rounded-lg border border-stone-300 bg-white px-3.5 py-2 text-xs font-bold hover:bg-stone-50"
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
                        class="rounded-lg bg-emerald-900 px-8 py-3 text-sm font-bold text-white hover:opacity-90 focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-emerald-900"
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
        <hr class="my-6 border-stone-300">

        <h3 class="font-bold">Riwayat Tindak Lanjut</h3>

        @forelse ($laporan->tindakLanjuts as $tindakLanjut)
            <div class="mt-4 rounded-lg border border-stone-200 p-4">
                <div class="flex flex-wrap justify-between gap-2">
                    <p class="text-sm font-bold">
                        {{ ucfirst($tindakLanjut->tipe ?? 'pengelola') }}
                    </p>

                    <p class="text-xs text-stone-500">
                        {{ $tindakLanjut->created_at->translatedFormat('j M Y, H:i') }}
                    </p>
                </div>

                <p class="mt-2 text-sm">
                    {{ $tindakLanjut->catatan }}
                </p>

                @if ($tindakLanjut->foto_bukti_path)
                    <img
                        src="{{ asset('storage/' . $tindakLanjut->foto_bukti_path) }}"
                        alt="Lampiran tindak lanjut"
                        class="mt-3 max-h-48 rounded-lg border border-stone-300"
                    >
                @endif
            </div>
        @empty
            <p class="mt-3 text-sm text-stone-500">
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

</x-app-layout>
