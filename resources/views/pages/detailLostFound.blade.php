@extends('layouts.layout')

@section('title', 'Detail Lost & Found')
@section('active', 'lost-found')

@section('content')
<main x-data="{}" class="mx-auto max-w-[1100px] px-4 py-8 sm:px-8 sm:py-10">
    <nav aria-label="Navigasi halaman" class="text-sm font-medium">
        <a href="{{ route('lostFound') }}" class="text-emerald-900 hover:underline">Lost &amp; Found</a> / Detail Postingan
    </nav>

    @if (session('status'))
        <p role="status" class="mt-4 rounded-md bg-emerald-100 p-3 text-emerald-900">{{ session('status') }}</p>
    @endif

    <article class="mt-4 rounded-lg border bg-white p-4 [overflow-wrap:anywhere] sm:p-8">
        <header class="border-b pb-5">
            <h1 class="my-2 text-2xl font-bold sm:text-3xl">{{ $laporanBarang->nama_barang }}</h1>
            <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-stone-600">
                <p>Diposting oleh <span class="font-semibold text-[#00452A]">{{ $laporanBarang->user->name }}</span> · <time datetime="{{ $laporanBarang->tanggal_lapor_barang->toAtomString() }}">{{ $laporanBarang->tanggal_lapor_barang->format('d/m/Y H:i') }}</time></p>
                {{-- @auth
                    @if (auth()->id() !== $laporanBarang->user_id)
                        <button type="button" x-on:click="$dispatch('tag-respons', { id: {{ $laporanBarang->user_id }} })" class="rounded px-2 py-1 font-medium text-emerald-900 hover:bg-emerald-50" aria-label="Tag {{ $laporanBarang->user->name }}">@ Tag</button>
                    @endif
                @endauth --}}
            </div>
        </header>

        <dl class="mt-5 grid gap-4 sm:grid-cols-2">
            <div>
                <dt class="text-sm font-semibold">Lokasi Terakhir</dt>
                <dd>{{ $laporanBarang->lokasi_barang }}</dd>
            </div>
            <div>
                <dt class="text-sm font-semibold">Tanggal Kejadian</dt>
                <dd><time datetime="{{ $laporanBarang->tanggal_kejadian->toDateString() }}">{{ $laporanBarang->tanggal_kejadian->format('d/m/Y') }}</time></dd>
            </div>
        </dl>

        @if ($laporanBarang->url_foto_barang)
            <figure class="my-5 rounded-md border bg-[#f2f4ef] p-3">
                <img src="{{ route('lostFound.foto', $laporanBarang) }}" alt="Foto {{ $laporanBarang->nama_barang }}" class="mx-auto max-h-96 max-w-full object-contain">
            </figure>
        @endif

        <h2 class="mb-1 mt-5 text-sm font-semibold">Deskripsi Barang</h2>
        <p class="whitespace-pre-wrap">{{ $laporanBarang->deskripsi_barang }}</p>

        {{-- @can('update', $laporanBarang)
            <div class="mt-5">
                <a href="{{ route('lostFound.edit', $laporanBarang) }}" class="rounded-md border px-4 py-2 text-sm font-medium text-emerald-900">Edit Postingan</a>
            </div>
        @endcan --}}
    </article>

    <section id="respons" class="mt-6 scroll-mt-6 rounded-lg border bg-white p-4 sm:p-8" aria-labelledby="judul-respons">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <h2 id="judul-respons" class="text-xl font-semibold">Respons &amp; Informasi</h2>
            <p class="text-sm text-stone-600">{{ $respons->total() }} respons</p>
        </div>

        <div class="space-y-3">
            @forelse ($respons as $balasan)
                <article class="rounded-md border bg-[#f2f4ef] p-4 text-sm [overflow-wrap:anywhere]">
                    <div class="flex flex-wrap items-center justify-between gap-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-semibold">{{ $balasan->user->name }}</h3>
                            {{-- @auth
                                @if (auth()->id() !== $balasan->user_id)
                                    <button type="button" x-on:click="$dispatch('tag-respons', { id: {{ $balasan->user_id }} })" class="rounded px-2 py-1 font-medium text-emerald-900 hover:bg-emerald-100" aria-label="Tag {{ $balasan->user->name }}">@ Tag</button>
                                @endif
                            @endauth --}}
                        </div>
                        <time datetime="{{ $balasan->tanggal_respons->toDateString() }}" class="text-stone-600">{{ $balasan->tanggal_respons->format('d/m/Y') }}</time>
                    </div>
                    {{-- @if ($balasan->penggunaDitag->isNotEmpty())
                        <div class="mt-2 flex flex-wrap gap-1.5">
                            @foreach ($balasan->penggunaDitag as $pengguna)
                                <span class="rounded bg-emerald-100 px-2 py-1 text-xs font-semibold text-emerald-900">{{ '@'.$pengguna->name }}</span>
                            @endforeach
                        </div>
                    @endif --}}
                    <p class="mt-2 whitespace-pre-wrap">{{ $balasan->respons_barang }}</p>
                    @can('update', $balasan)
                        <div class="mt-3 flex flex-wrap items-center gap-4">
                            <a href="{{ route('lostFound.respons.edit', [$laporanBarang, $balasan]) }}" class="font-medium text-emerald-900 hover:underline">Edit Respons</a>
                            <form method="POST" action="{{ route('lostFound.respons.destroy', [$laporanBarang, $balasan]) }}" onsubmit="return confirm('Hapus respons ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="font-medium text-red-700 hover:underline">Hapus Respons</button>
                            </form>
                        </div>
                    @endcan
                </article>
            @empty
                <p class="text-sm text-stone-600">Belum ada respons di halaman ini.</p>
            @endforelse
        </div>

        <div class="mt-4">{{ $respons->links() }}</div>

        @auth
            <form method="POST" action="{{ route('lostFound.respons.store', $laporanBarang) }}#respons" class="mt-5 border-t pt-5">
                @csrf
                <label for="respons_barang" class="text-sm font-medium">Tulis Respons</label>
                <textarea id="respons_barang" name="respons_barang" required maxlength="1000" rows="3" class="mt-1 block w-full rounded border p-3">{{ old('respons_barang') }}</textarea>
                <x-input-error :messages="$errors->get('respons_barang')" class="mt-1" />
                {{-- <x-tag-respons :peserta="$pesertaTag" /> --}}
                <button class="ml-auto mt-3 block rounded-md bg-[#00452f] px-5 py-3 font-medium text-white hover:bg-emerald-900">Kirim Respons</button>
            </form>
        @else
            <p class="mt-5 border-t pt-4 text-sm"><a href="{{ route('login') }}" class="font-semibold text-emerald-900 underline">Masuk</a> untuk menulis respons.</p>
        @endauth
    </section>
</main>
@endsection
