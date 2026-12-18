@extends('layouts.layout')

@section('title', 'Edit Respons')
@section('active', 'lost-found')

@section('content')
<main class="mx-auto max-w-[740px] px-4 py-8 sm:px-8 sm:py-10">
    <nav aria-label="Navigasi halaman" class="text-sm font-medium">
        <a href="{{ route('detailLostFound', $laporanBarang) }}#respons" class="text-emerald-900 hover:underline">{{ $laporanBarang->nama_barang }}</a> / Edit Respons
    </nav>
    <h1 class="mt-3 text-3xl font-bold">Edit Respons</h1>
    <form method="POST" action="{{ route('lostFound.respons.update', [$laporanBarang, $respon]) }}" class="mt-6 rounded-lg border bg-white p-4 sm:p-8">
        @csrf
        @method('PATCH')
        <label for="respons_barang" class="block font-medium">Isi Respons</label>
        <textarea id="respons_barang" name="respons_barang" required maxlength="1000" rows="4" class="mt-2 block w-full rounded border p-3">{{ old('respons_barang', $respon->respons_barang) }}</textarea>
        <x-input-error :messages="$errors->get('respons_barang')" class="mt-1" />
        <x-tag-respons :peserta="$pesertaTag" :tag-terpilih="$respon->penggunaDitag->modelKeys()" />
        <div class="mt-5 flex flex-wrap justify-end gap-2 border-t pt-4">
            <a href="{{ route('detailLostFound', $laporanBarang) }}#respons" class="rounded-md border px-4 py-3 font-medium text-emerald-900">Batal</a>
            <button class="rounded-md bg-[#00452f] px-4 py-3 font-medium text-white hover:bg-emerald-900">Simpan Perubahan</button>
        </div>
    </form>
</main>
@endsection
