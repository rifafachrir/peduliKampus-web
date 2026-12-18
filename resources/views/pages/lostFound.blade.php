@extends('layouts.layout')

@section('title', 'Lost & Found')
@section('active', 'lost-found')

@section('content')
<main x-data="{ namaPostingan: '', tujuanHapus: '' }" class="mx-auto max-w-[1100px] px-4 py-7 sm:px-8 sm:py-10">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">Forum Barang Hilang &amp; Temuan Kampus</h1>
            <p class="mt-1 text-sm text-stone-600">Laporkan barang yang hilang atau ditemukan di kampus.</p>
        </div>
        <div class="max-w-2xl flex items-center gap-2 rounded-md bg-[#00452f] px-5 py-3 hover:bg-emerald-900 font-medium text-white pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <a href="{{ route('buatPostingan') }}" class="">Buat Postingan</a>
        </div>
        
    </div>

    @if (session('status'))
        <p role="status" class="mt-5 rounded-md bg-emerald-100 p-3 text-emerald-900">{{ session('status') }}</p>
    @endif

    <form action="{{ route('lostFound') }}" method="GET" class="my-6 flex flex-wrap items-end gap-3 rounded-lg border bg-white p-4 sm:p-5">
        <label class="min-w-[12rem] flex-1 text-sm font-medium">Cari Barang atau Lokasi
            <input type="search" name="cari" value="{{ $filter['cari'] ?? '' }}" maxlength="120" class="mt-1 block h-11 w-full rounded border bg-[#f2f4ef] px-3 font-normal">
        </label>
        @auth
            <label class="text-sm font-medium">Kepemilikan
                <select name="pemilik" class="mt-1 h-11 w-full rounded border bg-[#f2f4ef] px-3 font-normal">
                    <option value="" default >Semua postingan</option>
                    <option value="saya" @selected(($filter['pemilik'] ?? null) === 'saya')>Postingan saya</option>
                    <option value="lainnya" @selected(($filter['pemilik'] ?? null) === 'lainnya')>Postingan orang lain</option>
                </select>
            </label>
        @endauth
        <button class="h-11 rounded-md border px-4 font-medium text-emerald-900 hover:bg-emerald-50">Terapkan</button>
        <x-input-error :messages="$errors->all()" class="w-full" />
    </form>

    <div class="space-y-3">
        @forelse ($laporan as $postingan)
            <article class="group relative rounded-lg border border-[#d7ddd5] bg-white p-4 [overflow-wrap:anywhere] hover:border-emerald-700 sm:p-6">
                <div class="flex items-start gap-4">
                    @if ($postingan->url_foto_barang)
                        <img src="{{ route('lostFound.foto', $postingan) }}" alt="Foto {{ $postingan->nama_barang }}" loading="lazy" decoding="async" width="96" height="96" class="h-16 w-16 shrink-0 rounded-md border bg-[#f2f4ef] object-cover sm:h-24 sm:w-24">
                    @endif
                    <div class="min-w-0 flex-1">
                        @if (auth()->id() === $postingan->user_id)
                            <p class="text-sm font-semibold text-[#00452A]">Postingan Anda • {{ $postingan->user->name }}</p>
                        @else
                            <p class="text-sm text-stone-600">{{ $postingan->user->name }}</p>
                        @endif
                        <h2 class="my-1 text-lg font-bold sm:text-xl">
                            <a href="{{ route('detailLostFound', $postingan) }}" class="after:absolute after:inset-0 after:rounded-lg group-hover:underline focus-visible:underline focus-visible:after:outline focus-visible:after:outline-2 focus-visible:after:outline-offset-2 focus-visible:after:outline-emerald-700">{{ $postingan->nama_barang }}</a>
                        </h2>
                        <p class="text-sm text-stone-600">{{ $postingan->lokasi_barang }}</p>
                        <p class="mt-2 text-sm text-stone-700 sm:text-base">{{ Str::limit($postingan->deskripsi_barang, 150) }}</p>
                    </div>
                </div>
                <footer class="mt-4 flex flex-wrap items-center gap-2 border-t pt-3 text-sm">
                    @php
                        $waktuHapus = $postingan->waktuKedaluwarsa();
                        $sisaHari = now()->diffInDays($waktuHapus, absolute: false);
                    @endphp
                    <div class="mr-auto flex flex-wrap items-center gap-x-3 gap-y-1">
                        <time datetime="{{ $waktuHapus->toAtomString() }}" class="font-mono text-xs {{ $sisaHari <= 2 ? 'text-red-700' : 'text-stone-700' }}">
                            @if ($sisaHari <= 0)
                                Menunggu penghapusan otomatis
                            @else
                                Terhapus otomatis: {{ $sisaHari < 1 ? 'kurang dari 1 hari lagi' : ceil($sisaHari).' hari lagi' }}
                            @endif
                        </time>
                        <span class="inline-flex items-center gap-1 whitespace-nowrap text-emerald-900">
                            <x-icon name="message" />
                            {{ $postingan->respons_count }} respons
                        </span>
                    </div>
                    @can('bump', $postingan)
                        @php($waktuBump = $postingan->waktuBumpBerikutnya())
                        <form method="POST" action="{{ route('lostFound.bump', $postingan) }}" class="relative z-10">
                            @csrf
                            <button @disabled($waktuBump->isFuture()) class="rounded-md border px-3 py-2 font-semibold text-[#00452A] hover:bg-emerald-50 disabled:bg-stone-100 disabled:text-stone-600">
                                BUMP
                                @if ($waktuBump->isFuture())
                                    <span class="font-normal">({{ $waktuBump->locale('id')->diffForHumans() }})</span>
                                @endif
                            </button>
                        </form>
                    @endcan
                    @can('delete', $postingan)
                        <button type="button" aria-haspopup="dialog" aria-controls="popup-hapus-postingan"
                            data-nama-postingan="{{ $postingan->nama_barang }}" data-tujuan-hapus="{{ route('lostFound.destroy', $postingan) }}"
                            x-on:click="namaPostingan = $el.dataset.namaPostingan; tujuanHapus = $el.dataset.tujuanHapus; $refs.popupHapus.showModal()"
                            class="relative z-10 rounded-md border px-3 py-2 font-medium text-red-700 hover:bg-red-50">Hapus Postingan</button>
                    @endcan
                </footer>
            </article>
        @empty
            <p class="rounded-lg border bg-white p-8 text-center">Tidak ada postingan yang sesuai.</p>
        @endforelse
    </div>

    {{ $laporan->onEachSide(1)->links('components.pagination') }}

    @if ($laporan->contains(fn ($postingan) => auth()->user()?->can('delete', $postingan)))
        <dialog id="popup-hapus-postingan" x-ref="popupHapus" aria-labelledby="judul-hapus-postingan" aria-describedby="deskripsi-hapus-postingan"
            x-on:click.self="$el.close()"
            class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-xl border bg-white p-0 text-[#202420] shadow-xl backdrop:bg-black/60">
            <form method="POST" x-bind:action="tujuanHapus" class="p-5 sm:p-6">
                @csrf
                @method('DELETE')
                <h2 id="judul-hapus-postingan" class="text-lg font-bold">Hapus postingan ini?</h2>
                <p id="deskripsi-hapus-postingan" class="mt-2 text-sm text-stone-600">
                    Postingan <strong class="break-words" x-text="namaPostingan"></strong> beserta seluruh responsnya akan dihapus permanen.
                </p>
                <div class="mt-5 flex flex-wrap justify-end gap-2 text-sm font-semibold">
                    <button type="button" autofocus x-on:click="$refs.popupHapus.close()" class="rounded-md border px-4 py-2 hover:bg-stone-100">Batal</button>
                    <button type="submit" class="rounded-md bg-red-700 px-4 py-2 text-white hover:bg-red-800">Ya, hapus</button>
                </div>
            </form>
        </dialog>
    @endif
</main>
@endsection
