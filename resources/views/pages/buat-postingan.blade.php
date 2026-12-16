@extends('layouts.layout')

@php
    $sedangEdit = $laporanBarang->exists;
    $judul = $sedangEdit ? 'Edit Postingan' : 'Buat Postingan';
    $tujuanBatal = $sedangEdit ? route('detailLostFound', $laporanBarang) : route('lostFound');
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

        <div>
            <label for="nama_barang" class="block font-medium">Nama Barang</label>
            <input id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $laporanBarang->nama_barang) }}" required maxlength="120" class="mt-2 block w-full rounded border p-3">
            <x-input-error :messages="$errors->get('nama_barang')" class="mt-1" />
        </div>

        <div>
            <label for="lokasi_barang" class="block font-medium">Lokasi Terakhir</label>
            <input id="lokasi_barang" name="lokasi_barang" value="{{ old('lokasi_barang', $laporanBarang->lokasi_barang) }}" required maxlength="255" class="mt-2 block w-full rounded border p-3">
            <x-input-error :messages="$errors->get('lokasi_barang')" class="mt-1" />
        </div>

        <div>
            <label for="tanggal_kejadian" class="block font-medium">Tanggal Kejadian</label>
            <input id="tanggal_kejadian" name="tanggal_kejadian" value="{{ old('tanggal_kejadian', $laporanBarang->tanggal_kejadian?->toDateString()) }}" type="date" max="{{ today()->toDateString() }}" required class="mt-2 block w-full rounded border p-3 sm:max-w-xs">
            <x-input-error :messages="$errors->get('tanggal_kejadian')" class="mt-1" />
        </div>

        <div>
            <label for="deskripsi_barang" class="block font-medium">Deskripsi</label>
            <textarea id="deskripsi_barang" name="deskripsi_barang" required maxlength="2000" rows="5" class="mt-2 block w-full rounded border p-3">{{ old('deskripsi_barang', $laporanBarang->deskripsi_barang) }}</textarea>
            <x-input-error :messages="$errors->get('deskripsi_barang')" class="mt-1" />
        </div>

        <div class="rounded-md border border-dashed border-stone-300 bg-[#f2f4ef] p-4">
            <label for="foto" class="block font-medium">{{ $laporanBarang->url_foto_barang ? 'Ganti Foto' : 'Unggah Foto' }}</label>
            <p id="petunjuk-foto" class="mt-1 text-sm text-stone-600">Opsional. Gunakan JPG atau PNG dengan ukuran maksimal 2 MB.</p>
            @if ($laporanBarang->url_foto_barang)
                <img src="{{ route('lostFound.foto', $laporanBarang) }}" alt="Foto barang saat ini" class="mt-3 h-20 w-20 rounded object-cover">
            @endif
            <input id="foto" name="foto" type="file" accept="image/jpeg,image/png" aria-describedby="petunjuk-foto" class="mt-3 block w-full text-sm">
            <x-input-error :messages="$errors->get('foto')" class="mt-1" />
        </div>

        <div class="flex flex-wrap justify-end gap-2 border-t pt-4">
            <a href="{{ $tujuanBatal }}" class="rounded-md border px-4 py-3 font-medium text-emerald-900">Batal</a>
            <button class="rounded-md bg-[#00452f] px-4 py-3 font-medium text-white hover:bg-emerald-900">{{ $sedangEdit ? 'Simpan Perubahan' : 'Terbitkan Postingan' }}</button>
        </div>
    </form>
</main>
@endsection
