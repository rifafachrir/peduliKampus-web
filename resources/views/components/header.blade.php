@props(['active' => ''])

<header {{ $attributes->class(['w-full border-b border-gray-200 bg-[#f8f9f4]']) }}
    x-data="{ open: false }"
    x-on:click.outside="open = false"
    x-on:keydown.escape="if (open) { open = false; $refs.toggle.focus() }">

    <nav aria-label="Navigasi utama" class="flex flex-wrap items-center gap-2 px-3 py-3 sm:px-4 lg:gap-5 xl:gap-10">
        {{-- Logo --}}
        <div class="flex items-center gap-2 text-lg font-bold text-[#123422] sm:text-xl">
            <div class="rounded-md bg-[#1a4731] p-1.5 text-white">
                <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            KampusCare
        </div>

        <button type="button" x-ref="toggle" x-on:click="open = !open"
            x-bind:aria-expanded="open" aria-controls="kampus-menu" aria-label="Menu navigasi"
            class="order-3 grid h-11 w-11 place-items-center rounded-md text-[#1a4731] hover:bg-[#e6efe9] lg:hidden">
            <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path x-bind:d="open ? 'M6 6l12 12M6 18L18 6' : 'M3 6h18M3 12h18M3 18h18'" d="M3 6h18M3 12h18M3 18h18"/>
            </svg>
        </button>

        {{-- Satu daftar menu untuk desktop dan perangkat seluler. --}}
        <div id="kampus-menu" x-bind:class="open ? 'flex' : 'hidden'"
            x-on:click="if ($event.target.closest('a')) open = false"
            class="order-4 w-full flex-col gap-2 text-sm font-medium text-gray-600 lg:order-none lg:flex lg:w-auto lg:flex-row">
            <a href="{{ route('home') }}" @if ($active === 'peta') aria-current="page" @endif
                @class([
                    'rounded-md px-4 py-3 transition-colors lg:px-3 lg:py-2 xl:px-4',
                    'bg-[#e6efe9] text-[#1a4731]' => $active === 'peta',
                    'hover:text-[#1a4731]' => $active !== 'peta',
                ])>Peta Kampus</a>
            <a href="{{ route('laporan') }}" @if ($active === 'laporan') aria-current="page" @endif
                @class([
                    'rounded-md px-4 py-3 transition-colors lg:px-3 lg:py-2 xl:px-4',
                    'bg-[#e6efe9] text-[#1a4731]' => $active === 'laporan',
                    'hover:text-[#1a4731]' => $active !== 'laporan',
                ])>Laporan Fasilitas</a>
            <a href="{{ route('lostFound') }}" @if ($active === 'lost-found') aria-current="page" @endif
                @class([
                    'rounded-md px-4 py-3 transition-colors lg:px-3 lg:py-2 xl:px-4',
                    'bg-[#e6efe9] text-[#1a4731]' => $active === 'lost-found',
                    'hover:text-[#1a4731]' => $active !== 'lost-found',
                ])>Lost &amp; Found</a>
            <div class="border-t px-4 py-3 sm:hidden">
                <p class="font-semibold text-gray-900">Farah Azzahra</p>
                <p class="text-xs text-gray-500">Rekayasa Perangkat Lunak</p>
            </div>
        </div>

        <div class="order-2 ml-auto flex items-center gap-2 text-sm sm:gap-3">
            {{-- Notifikasi --}}
            <button type="button" aria-label="3 notifikasi"
                class="relative rounded-md border border-gray-300 bg-white p-2 shadow-sm hover:bg-gray-50">
                <svg aria-hidden="true" class="h-5 w-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <span class="absolute -right-1.5 -top-1.5 flex h-4 w-4 items-center justify-center rounded-full border border-white bg-orange-500 text-[10px] font-bold text-white">3</span>
            </button>

            {{-- Profil --}}
            <div class="hidden items-center gap-3 min-[375px]:flex sm:rounded-md sm:border sm:border-gray-300 sm:bg-white sm:px-3 sm:py-1.5 sm:shadow-sm">
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-[#1a4731] text-xs font-bold text-white">FA</div>
                <div class="hidden pr-2 text-left sm:block">
                    <p class="text-xs font-semibold leading-tight text-gray-900">Farah Azzahra</p>
                </div>
            </div>

            {{-- Keluar --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Keluar" aria-label="Keluar"
                    class="rounded-md border border-gray-300 bg-white p-2 shadow-sm transition-colors hover:border-red-200 hover:bg-red-50 hover:text-red-600">
                    <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </button>
            </form>
        </div>
    </nav>
</header>
