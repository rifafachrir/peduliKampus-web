@extends('layouts.layout')

@section('title', 'Akses ditolak')

@section('content')
    <main class="grid min-h-[calc(100dvh-4.5rem)] place-items-center px-4 py-10">
        <section class="flex w-full max-w-md flex-col items-center gap-6 rounded-2xl border border-gray-200 bg-white p-6 text-center shadow-sm sm:p-10">
            <div class="flex items-center gap-2 text-7xl font-bold leading-none text-[#1a4731]" aria-label="403">
                <span aria-hidden="true">4</span>
                <span class="grid size-16 place-items-center rounded-full bg-[#e6efe9]">
                    <x-icon name="lock" class="!size-8" />
                </span>
                <span aria-hidden="true">3</span>
            </div>

            <div class="flex flex-col gap-2">
                <h1 class="text-2xl font-bold text-[#123422]">Akses ditolak</h1>
                <p class="text-sm leading-6 text-gray-600">
                    @if (request()->routeIs('pengelola.*'))
                        Hanya pengelola yang dapat mengakses halaman ini.
                    @else
                        Akun kamu tidak memiliki izin untuk membuka halaman ini atau melakukan tindakan tersebut.
                    @endif
                </p>
            </div>

            <x-button :href="route('home')">Kembali ke Peta Kampus</x-button>
        </section>
    </main>
@endsection
