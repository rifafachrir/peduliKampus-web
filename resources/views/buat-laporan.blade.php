<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan - KampusCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f8f9f4] text-gray-800 font-sans antialiased min-h-screen">

    <!-- navbar -->
    <nav class="bg-[#f8f9f4] border-b border-gray-200 px-4 py-3 flex items-center justify-between w-full">
        <div class="flex items-center gap-10">
            <div class="flex items-center gap-2 font-bold text-xl text-[#123422]">
                <div class="bg-[#1a4731] text-white p-1.5 rounded-md">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                KampusCare
            </div>
            
            <div class="hidden md:flex gap-2 text-sm font-medium text-gray-600">
                <a href="#" class="px-4 py-2 hover:text-[#1a4731] transition-colors">Peta Kampus</a>
                <a href="/laporan" class="px-4 py-2 bg-[#e6efe9] text-[#1a4731] rounded-md">Laporan Fasilitas</a>
                <a href="#" class="px-4 py-2 hover:text-[#1a4731] transition-colors">Lost & Found</a>
            </div>
        </div>

        <div class="flex items-center gap-3 text-sm">
            <button class="relative p-2 border border-gray-300 rounded-md bg-white hover:bg-gray-50 shadow-sm">
                <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                <span class="absolute -top-1.5 -right-1.5 bg-orange-500 text-white text-[10px] font-bold w-4 h-4 flex items-center justify-center rounded-full border border-white">3</span>
            </button>

            <div class="flex items-center gap-3 border border-gray-300 rounded-md px-3 py-1.5 bg-white shadow-sm cursor-pointer hover:bg-gray-50">
                <div class="bg-[#1a4731] text-white rounded-full w-8 h-8 flex items-center justify-center text-xs font-bold">FA</div>
                <div class="hidden sm:block text-left pr-2">
                    <p class="font-semibold text-xs text-gray-900 leading-tight">Farah Azzahra</p>
                    <p class="text-[10px] text-gray-500 leading-tight">Rekayasa Perangkat Lunak</p>
                </div>
            </div>

            <button class="p-2 border border-gray-300 rounded-md bg-white hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition-colors shadow-sm" title="Keluar">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
            </button>
        </div>
    </nav>

    <main class="w-full max-w-4xl mx-auto px-6 py-8">
        
        <!-- header -->
        <div class="mb-8">
            <p class="text-sm text-gray-500 mb-1">
                <a href="{{ route('laporan.index') }}" class="hover:text-[#1a4731] transition-colors">Laporan Fasilitas</a> 
                <span class="mx-1">/</span> 
                <span class="text-gray-900 font-medium">Buat Laporan</span>
            </p>
            <h1 class="text-3xl font-bold text-gray-900 mb-1.5">Buat Laporan</h1>
            <p class="text-gray-600 text-sm">Laporkan kerusakan atau kendala fasilitas kampus agar pengelola dapat menindaklanjutinya.</p>
        </div>

        <!-- kotak form -->
        <div class="bg-white border border-gray-200 rounded-lg p-8 shadow-sm">
            
            <h2 class="text-xl font-bold text-gray-900 mb-6">Informasi Keluhan</h2>
            <hr class="border-gray-200 mb-6">

            {{-- Pesan Error Validasi --}}
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- lokasi -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-800 mb-2">Gedung</label>
                        <div class="relative">
                            <select id="gedung" name="gedung" required class="bg-white border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full p-3 appearance-none text-gray-600">
                                <option value="" disabled selected>Pilih Gedung</option>
                                <option value="Gedung Biru">Gedung Biru</option>
                                <option value="Gedung Baru">Gedung Baru</option>
                                <option value="Gedung Abu">Gedung Abu</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-800 mb-2">Ruangan</label>
                        <div class="relative">
                            <select id="ruangan" name="ruangan" required disabled class="bg-white border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full p-3 appearance-none text-gray-400">
                                <option value="" disabled selected>Pilih Ruangan</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-800 mb-2">Fasilitas</label>
                        <div class="relative">
                            <select id="fasilitas" name="jenis_fasilitas" required disabled class="bg-white border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full p-3 appearance-none text-gray-400">
                                <option value="" disabled selected>Pilih Fasilitas</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- judul -->
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-gray-800 mb-2">Judul Keluhan</label>
                    <input type="text" name="judul" value="{{ old('judul') }}" required class="bg-white border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full p-3" placeholder="Contoh: AC tidak dingin">
                </div>

                <!-- desc -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-800 mb-2">Deskripsi</label>
                    <textarea name="deskripsi" rows="4" required class="bg-white border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full p-3 resize-none" placeholder="Jelaskan kendala yang terjadi, kapan mulai terlihat, dan dampaknya.">{{ old('deskripsi') }}</textarea>
                </div>

                <!-- up foto -->
                <div class="mb-8">
                    <label class="block text-sm font-semibold text-gray-800 mb-2">Foto</label>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 flex items-center justify-between bg-[#f8f9fa] hover:bg-gray-100 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="bg-white p-2 rounded-md shadow-sm border border-gray-200">
                                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Unggah foto kondisi fasilitas</p>
                                <p class="text-xs text-gray-500">Format JPG atau PNG. Maks 2MB.</p>
                            </div>
                        </div>
                        <input type="file" name="foto" accept="image/*" class="text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-[#1a4731] file:text-white hover:file:bg-[#123422]">
                    </div>
                </div>

                <hr class="border-gray-200 mb-6">

                <!-- tombol -->
                <div class="flex justify-end gap-3">
                    <a href="{{ route('laporan.index') }}" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 px-6 py-2.5 rounded-md font-medium text-sm transition-colors shadow-sm">
                        Batal
                    </a>
                    <button type="submit" class="bg-[#1a4731] hover:bg-[#123422] text-white px-6 py-2.5 rounded-md font-medium text-sm transition-colors shadow-sm">
                        Kirim Laporan
                    </button>
                </div>

            </form>
        </div>
    </main>

    <!-- dropdown -->
    <script>
        const dataRuangan = {
            'Gedung Biru': ['Ruang Kuliah B.302', 'Ruang Dosen', 'Toilet Sayap Barat'],
            'Gedung Baru': ['Lab. Bahasa', 'Perpustakaan', 'Lobi Utama'],
            'Gedung Abu': ['Lab. Embedded', 'Lab. RPL', 'Lab. iMac']
        };

        const dataFasilitas = {
            'Ruang Kuliah B.302': ['AC', 'Proyektor', 'Kursi & Meja', 'Smart TV', 'Papan Tulis'],
            'Ruang Dosen': ['AC', 'Meja Dosen', 'Kelistrikan'],
            'Toilet Sayap Barat': ['Sanitasi', 'Pintu', 'Lampu', 'Sabun'],
            'Lab. Bahasa': ['AC', 'Komputer', 'Wifi',  'Proyektor', 'Papan Tulis'],
            'Perpustakaan': ['AC', 'Wifi', 'Meja', 'Kursi', 'Loker', 'Rak Buku'],
            'Lobi Utama': ['Lampu', 'Sofa', 'Tanaman'],
            'Lab. Embedded': ['AC', 'Komputer', 'Wifi', 'Proyektor', 'Papan Tulis'],
            'Lab. RPL': ['AC', 'Komputer', 'Wifi', 'Meja', 'Kursi', 'Proyektor', 'Papan Tulis'],
            'Lab. iMac': ['AC', 'Komputer', 'Wifi', 'Meja', 'Kursi', 'Smart TV']
        };

        const gedungSelect = document.getElementById('gedung');
        const ruanganSelect = document.getElementById('ruangan');
        const fasilitasSelect = document.getElementById('fasilitas');

        gedungSelect.addEventListener('change', function() {
            ruanganSelect.innerHTML = '<option value="" disabled selected>Pilih Ruangan</option>';
            fasilitasSelect.innerHTML = '<option value="" disabled selected>Pilih Fasilitas</option>';
            fasilitasSelect.disabled = true;
            fasilitasSelect.classList.add('text-gray-400');

            const gedung = this.value;
            if (dataRuangan[gedung]) {
                dataRuangan[gedung].forEach(ruangan => {
                    const option = document.createElement('option');
                    option.value = ruangan;
                    option.textContent = ruangan;
                    ruanganSelect.appendChild(option);
                });
                ruanganSelect.disabled = false;
                ruanganSelect.classList.remove('text-gray-400');
            }
        });

        ruanganSelect.addEventListener('change', function() {
            fasilitasSelect.innerHTML = '<option value="" disabled selected>Pilih Fasilitas</option>';
            const ruangan = this.value;
            if (dataFasilitas[ruangan]) {
                dataFasilitas[ruangan].forEach(fasilitas => {
                    const option = document.createElement('option');
                    option.value = fasilitas;
                    option.textContent = fasilitas;
                    fasilitasSelect.appendChild(option);
                });
                fasilitasSelect.disabled = false;
                fasilitasSelect.classList.remove('text-gray-400');
            }
        });
    </script>
</body>
</html>