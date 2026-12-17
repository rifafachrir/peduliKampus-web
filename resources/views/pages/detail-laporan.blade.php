<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan - KampusCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f8f9f4] text-gray-800 font-sans antialiased min-h-screen">

    <x-header active="laporan" />

    <main class="w-full max-w-4xl mx-auto px-6 py-8">
        
        <div class="mb-6">
            <p class="text-sm text-gray-500 mb-2">
                <a href="{{ route('laporan.index') }}" class="hover:text-[#1a4731] transition-colors">Laporan Fasilitas</a> 
                <span class="mx-1">/</span> 
                <span class="text-gray-900 font-medium">Detail Laporan</span>
            </p>
            <h1 class="text-3xl font-bold text-gray-900">Detail Laporan</h1>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg p-8 shadow-sm">
            
            <div class="mb-6">
                <div class="flex justify-between items-start mb-3">
                    <div class="text-xs text-gray-500 font-medium">
                        #{{ $laporan->kode_laporan }}
                    </div>
                    @php
                        $badge = match($laporan->status) {
                            'Selesai' => 'bg-[#f0fdf4] text-green-700',
                            'Diproses' => 'bg-[#fff7ed] text-orange-700',
                            'Ditolak' => 'bg-[#fef2f2] text-red-700',
                            default => 'bg-gray-100 text-gray-700',
                        };
                    @endphp
                    <span class="{{ $badge }} text-xs font-semibold px-3 py-1.5 rounded-md flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span> {{ $laporan->status }}
                    </span>
                </div>

                <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $laporan->judul }}</h2>
                <p class="text-sm text-gray-500 mb-6 flex items-center gap-2">
                    <span>{{ $laporan->gedung }}</span>
                    <span class="text-[8px]">&bull;</span>
                    <span>{{ $laporan->ruangan }}</span>
                    <span class="text-[8px]">&bull;</span>
                    <span>{{ $laporan->jenis_fasilitas }}</span>
                </p>

                <hr class="border-gray-200">
            </div>

            <!-- deskripsi -->
            <div class="mb-6">
                <h3 class="text-sm font-semibold text-gray-800 mb-3">Deskripsi Keluhan</h3>
                <p class="text-sm text-gray-700 leading-relaxed">
                    {{ $laporan->deskripsi }}
                </p>
                <p class="text-xs text-gray-500 mt-2">
                    Dilaporkan pada {{ $laporan->created_at->translatedFormat('d F Y, H:i') }}
                </p>
            </div>

            <!-- foto -->
            @if ($laporan->foto)
            <div class="mb-6">
                <h3 class="text-sm font-semibold text-gray-800 mb-3">Foto Kondisi</h3>
                <img src="{{ asset('storage/' . $laporan->foto) }}" alt="Foto laporan" class="rounded-lg max-h-80 border border-gray-200">
            </div>
            @endif

            <!-- respon pengelola -->
            <div class="bg-[#f8f9fa] border border-gray-200 rounded-lg p-5 mb-8">
                <div class="flex justify-between items-center mb-3">
                    <div class="flex items-center gap-2 text-sm font-bold text-[#1a4731]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                            </path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z">
                            </path>
                        </svg>
                        Respons Pengelola Kampus
                    </div>

                @if ($laporan->tindakLanjuts->where('tipe', 'pengelola')->isNotEmpty())
                     <span class="text-xs text-green-700 font-medium">Sudah ada respons</span>
                @else
                    <span class="text-xs text-gray-500">Belum ada respons</span>
                @endif
                </div>
                
                @forelse ($laporan->tindakLanjuts->where('tipe', 'pengelola') as $tindakLanjut)
                    <div class="border-t border-gray-200 pt-3 mt-3 first:border-0 first:pt-0 first:mt-0">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-xs font-semibold text-gray-600">
                                {{ $tindakLanjut->status }}
                            </span>

                            <span class="text-xs text-gray-500">
                                {{ $tindakLanjut->created_at->translatedFormat('d F Y, H:i') }}
                            </span>
                        </div>

                        <p class="text-sm text-gray-700 leading-relaxed">
                            {{ $tindakLanjut->catatan }}
                        </p>

                        @if ($tindakLanjut->foto_bukti_path)
                            <div class="mt-3">
                                <p class="text-xs font-semibold text-gray-600 mb-2">Foto Bukti Perbaikan</p>
                                <img
                                    src="{{ asset('storage/' . $tindakLanjut->foto_bukti_path) }}"
                                    alt="Foto bukti perbaikan"
                                    class="rounded-lg max-h-64 border border-gray-200"
                                >
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-gray-700">
                        Pengelola kampus belum memberikan respons untuk laporan ini.
                    </p>
                @endforelse
            </div>

            <!-- pengajuan peninjauan ulang -->
            @auth
                @if (auth()->id() === $laporan->user_id && $laporan->status === 'Selesai')
                    @php
                        $permintaanMenunggu = $laporan->permintaanPeninjauanUlang()
                            ->where('status', 'Menunggu')
                            ->exists();

                        $jumlahResponsPeninjauan = $laporan->tindakLanjuts()
                            ->where('tipe', 'pengelola')
                            ->whereNotNull('permintaan_peninjauan_ulang_id')
                            ->count();
                    @endphp

                    <div class="mb-8 rounded-lg border border-amber-300 bg-amber-50 p-5">
                        <h3 class="text-lg font-bold text-gray-900">
                            Ajukan Peninjauan Ulang
                        </h3>

                        <p class="mt-2 text-sm text-gray-700">
                            Jika perbaikan belum sesuai atau masalah masih terjadi,
                            kamu dapat meminta Pengelola meninjau kembali laporan ini.
                        </p>

                        <p class="mt-2 text-xs text-gray-600">
                            Respons peninjauan ulang:
                            {{ $jumlahResponsPeninjauan }} dari 2 digunakan.
                        </p>

                        @if ($permintaanMenunggu)
                            <p class="mt-4 rounded-md bg-white p-3 text-sm font-semibold text-amber-800">
                                Permintaan peninjauan ulang kamu sedang menunggu respons Pengelola.
                            </p>
                        @elseif ($jumlahResponsPeninjauan >= 2)
                            <p class="mt-4 rounded-md bg-white p-3 text-sm font-semibold text-red-700">
                                Kesempatan peninjauan ulang sudah habis.
                            </p>
                        @else
                            <form
                                action="{{ route('laporan.peninjauan-ulang.store', $laporan->id) }}"
                                method="POST"
                                enctype="multipart/form-data"
                                class="mt-4"
                            >
                                @csrf

                                <div class="mb-4">
                                    <label for="alasan" class="mb-2 block text-sm font-semibold text-gray-800">
                                        Alasan Peninjauan Ulang *
                                    </label>

                                    <textarea
                                        id="alasan"
                                        name="alasan"
                                        rows="4"
                                        required
                                        maxlength="1000"
                                        class="block w-full rounded-md border border-gray-300 bg-white p-3 text-sm focus:border-[#1a4731] focus:ring-[#1a4731]"
                                        placeholder="Jelaskan mengapa laporan perlu ditinjau ulang..."
                                    >{{ old('alasan') }}</textarea>

                                    @error('alasan')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="foto_bukti" class="mb-2 block text-sm font-semibold text-gray-800">
                                        Foto Bukti (Opsional)
                                    </label>

                                    <input
                                        type="file"
                                        id="foto_bukti"
                                        name="foto_bukti"
                                        accept="image/png,image/jpeg"
                                        class="block w-full rounded-md border border-gray-300 bg-white p-3 text-sm"
                                    >

                                    <p class="mt-1 text-xs text-gray-500">
                                        JPG atau PNG, maksimal 2 MB.
                                    </p>

                                    @error('foto_bukti')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex justify-end">
                                    <button
                                        type="submit"
                                        class="rounded-md bg-[#1a4731] px-6 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#123422]"
                                    >
                                        Ajukan Peninjauan Ulang
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
                @endif
            @endauth

            <!-- tindak lanjut pelapor -->
            <div>
                <div class="flex justify-between items-end mb-3">
                    <h3 class="text-lg font-bold text-gray-900">Tindak Lanjut Pelapor</h3>
                    <span class="text-xs font-medium text-gray-500">0 dari 2 digunakan</span>
                </div>

                @auth
                    @if (auth()->id() === $laporan->user_id)
                        {{-- Riwayat tindak lanjut pelapor --}}
                        @php
                            $tindakLanjutPelapor = $laporan->tindakLanjuts->where('tipe', 'pelapor');
                        @endphp
                        @foreach ($tindakLanjutPelapor as $item)
                            <div class="bg-gray-50 border border-gray-200 rounded-md p-3 mb-2 text-sm">
                                {{ $item->catatan }}
                                <span class="text-xs text-gray-500 block">
                                    {{ $item->created_at->translatedFormat('d F Y, H:i') }}
                                </span>
                            </div>
                        @endforeach

                        <form action="{{ route('laporan.tindak-lanjut-pelapor', $laporan->id) }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label class="block text-sm font-semibold text-gray-800 mb-2">Kirim Tanggapan Tambahan</label>
                                <input type="text" name="catatan" required class="bg-white border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full p-3" placeholder="Tulis konfirmasi atau kendala lanjutan jika perbaikan belum tuntas...">
                            </div>

                            <div class="flex justify-end">
                                <button type="submit" class="bg-[#1a4731] hover:bg-[#123422] text-white px-6 py-2.5 rounded-md font-medium text-sm transition-colors shadow-sm">
                                    Kirim Tindak Lanjut
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="bg-gray-100 text-gray-600 text-sm p-4 rounded-md">
                            Hanya pelapor yang dapat mengirim tindak lanjut.
                        </div>
                    @endif
                @else
                    <div class="bg-gray-100 text-gray-600 text-sm p-4 rounded-md">
                        <a href="{{ route('login') }}" class="text-[#1a4731] font-semibold">Login</a> sebagai pelapor untuk mengirim tindak lanjut.
                    </div>
                @endauth
            </div>

        </div>

    </main>
</body>
</html>