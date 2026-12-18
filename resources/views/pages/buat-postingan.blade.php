@extends('layouts.layout')

@php
    $sedangEdit = $laporanBarang->exists;
    $judul = $sedangEdit ? 'Edit Postingan' : 'Buat Postingan';
    $tujuanBatal = $sedangEdit ? route('detailLostFound', $laporanBarang) : route('lostFound');
    $wajibFoto = ! $laporanBarang->url_foto_barang;
    $nilaiInput = static function (string $field, ?string $default = null): string {
        $nilai = old($field, $default);

        return is_string($nilai) ? $nilai : '';
    };
@endphp

@section('title', $judul)
@section('active', 'lost-found')

@section('content')
<main class="mx-auto max-w-[964px] px-4 py-8 sm:px-8 sm:py-10">
    <nav aria-label="Navigasi halaman" class="text-sm font-medium">
        <a href="{{ route('lostFound') }}" class="text-emerald-900 hover:underline">Lost &amp; Found</a> / {{ $judul }}
    </nav>
    <h1 class="mt-3 text-3xl font-bold">{{ $judul }}</h1>

    <form method="POST" action="{{ $sedangEdit ? route('lostFound.update', $laporanBarang) : route('lostFound.store') }}" enctype="multipart/form-data" class="mt-6 space-y-5 rounded-lg border bg-white p-4 sm:p-8">
        @csrf
        @if ($sedangEdit)
            @method('PATCH')
        @endif

        @if ($errors->any())
            <p role="alert" class="rounded-md border border-red-200 bg-red-50 p-3 text-sm font-medium text-red-800">Periksa kembali kolom yang ditandai di bawah ini.</p>
        @endif

        <div>
            <label for="nama_barang" class="block font-medium">Nama Barang <span @class(['text-[#1a4731]', 'font-bold' => true])>*</span></label>
            <input id="nama_barang" name="nama_barang" value="{{ $nilaiInput('nama_barang', $laporanBarang->nama_barang) }}" required maxlength="120"
                @error('nama_barang') aria-invalid="true" aria-describedby="nama-barang-error" @enderror
                class="mt-2 block w-full rounded border p-3 @error('nama_barang') border-red-600 @enderror">
            <x-input-error id="nama-barang-error" :messages="$errors->get('nama_barang')" class="mt-1" />
        </div>

        <div>
            <label for="lokasi_barang" class="block font-medium">Lokasi Terakhir <span @class(['text-[#1a4731]', 'font-bold' => true])>*</span></label>
            <input id="lokasi_barang" name="lokasi_barang" value="{{ $nilaiInput('lokasi_barang', $laporanBarang->lokasi_barang) }}" required maxlength="255"
                @error('lokasi_barang') aria-invalid="true" aria-describedby="lokasi-barang-error" @enderror
                class="mt-2 block w-full rounded border p-3 @error('lokasi_barang') border-red-600 @enderror">
            <x-input-error id="lokasi-barang-error" :messages="$errors->get('lokasi_barang')" class="mt-1" />
        </div>

        <div>
            <label for="tanggal_kejadian" class="block font-medium">Tanggal Kejadian <span @class(['text-[#1a4731]', 'font-bold' => true])>*</span></label>
            <input id="tanggal_kejadian" name="tanggal_kejadian" value="{{ $nilaiInput('tanggal_kejadian', $laporanBarang->tanggal_kejadian?->toDateString()) }}" type="date" max="{{ today()->toDateString() }}" required
                @error('tanggal_kejadian') aria-invalid="true" aria-describedby="tanggal-kejadian-error" @enderror
                class="mt-2 block w-full rounded border p-3 sm:max-w-xs @error('tanggal_kejadian') border-red-600 @enderror">
            <x-input-error id="tanggal-kejadian-error" :messages="$errors->get('tanggal_kejadian')" class="mt-1" />
        </div>

        <div>
            <label for="deskripsi_barang" class="block font-medium">Deskripsi <span @class(['text-[#1a4731]', 'font-bold' => true])>*</span></label>
            <textarea id="deskripsi_barang" name="deskripsi_barang" required maxlength="2000" rows="5"
                @error('deskripsi_barang') aria-invalid="true" aria-describedby="deskripsi-barang-error" @enderror
                class="mt-2 block w-full rounded border p-3 @error('deskripsi_barang') border-red-600 @enderror">{{ $nilaiInput('deskripsi_barang', $laporanBarang->deskripsi_barang) }}</textarea>
            <x-input-error id="deskripsi-barang-error" :messages="$errors->get('deskripsi_barang')" class="mt-1" />
        </div>

        <div class="rounded-md border border-dashed border-stone-300 bg-[#f2f4ef] p-4">
            <label for="foto" class="block font-medium"> 
                {{ $wajibFoto ? 'Unggah Foto' : 'Ganti Foto' }} @if ($wajibFoto)<span class="font-bold text-[#1a4731]">*</span>@endif
            </label>
            <p id="petunjuk-foto" class="mt-1 text-sm text-stone-600">{{ $wajibFoto ? 'Wajib diisi.' : 'Opsional jika ingin mengganti foto.' }} Gunakan JPG atau PNG dengan ukuran maksimal 2 MB.</p>
            @if ($errors->any())
                <p class="mt-1 text-sm text-stone-600">Pilih ulang foto jika sebelumnya sudah dipilih.</p>
            @endif
            @if ($laporanBarang->url_foto_barang)
                <img src="{{ route('lostFound.foto', $laporanBarang) }}" alt="Foto barang saat ini" class="mt-3 h-20 w-20 rounded object-cover">
            @endif
            <input id="foto" name="foto" type="file" accept="image/jpeg,image/png" @required($wajibFoto)
                aria-describedby="petunjuk-foto @error('foto') foto-error @enderror" @error('foto') aria-invalid="true" @enderror
                class="mt-3 block w-full text-sm">
            <x-input-error id="foto-error" :messages="$errors->get('foto')" class="mt-1" />
        </div>

        <div class="flex flex-wrap justify-end gap-2 border-t pt-4">
            <a href="{{ $tujuanBatal }}" class="rounded-md border px-4 py-3 font-medium text-emerald-900">Batal</a>
            <button class="rounded-md bg-[#00452f] px-4 py-3 font-medium text-white hover:bg-emerald-900">{{ $sedangEdit ? 'Simpan Perubahan' : 'Terbitkan Postingan' }}</button>
        </div>
    </form>
</main>
@endsection
