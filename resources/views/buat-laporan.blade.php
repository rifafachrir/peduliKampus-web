<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan - KampusCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f8f9f4] text-gray-800 font-sans antialiased min-h-screen">

    <x-header active="laporan" />

    <!-- main -->
    <main class="w-full max-w-4xl mx-auto px-6 py-8">
        
        <!-- header halaman -->
        <div class="mb-8">
            <p class="text-sm text-gray-500 mb-1">
                <a href="/laporan" class="hover:text-[#1a4731] transition-colors">Laporan Fasilitas</a> 
                <span class="mx-1">/</span> 
                <span class="text-gray-900 font-medium">Buat Laporan</span>
            </p>
            <h1 class="text-3xl font-bold text-gray-900 mb-1.5">Buat Laporan</h1>
            <p class="text-gray-600 text-sm">Laporkan kerusakan atau kendala fasilitas kampus agar pengelola dapat menindaklanjutinya.</p>
        </div>

        <!-- kotak form -->
        <div class="bg-white border border-gray-200 rounded-lg p-8 shadow-sm">
            
            <h2 class="text-xl font-bold text-gray-900 mb-6">Formulir Laporan</h2>
            <hr class="border-gray-200 mb-6">

            <form action="#" method="POST">
                
                <!-- form lapor -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    
                    <!-- pilih gedung -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-800 mb-2">Gedung</label>
                        <div class="relative">
                            <select id="gedung" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full p-3 appearance-none text-gray-600">
                                <option value="" disabled selected>Pilih Gedung</option>
                                <option value="biru">Gedung Biru</option>
                                <option value="baru">Gedung Baru</option>
                                <option value="abu">Gedung Abu</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    <!-- pilih ruangan -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-800 mb-2">Ruangan</label>
                        <div class="relative">
                            <select id="ruangan" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full p-3 appearance-none text-gray-400" disabled>
                                <option value="" disabled selected>Pilih Ruangan</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    <!-- pilih fasilitas -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-800 mb-2">Fasilitas</label>
                        <div class="relative">
                            <select id="fasilitas" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full p-3 appearance-none text-gray-400" disabled>
                                <option value="" disabled selected>Pilih Fasilitas</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- judul keluhan -->
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-gray-800 mb-2">Judul Keluhan</label>
                    <input type="text" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full p-3" placeholder="Contoh: AC tidak dingin">
                </div>

                <!-- deskripsi -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-800 mb-2">Deskripsi</label>
                    <textarea rows="4" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full p-3 resize-none" placeholder="Jelaskan kendala yang terjadi, kapan mulai terlihat, dan dampaknya."></textarea>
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
                                <p class="text-xs text-gray-500">Format JPG atau PNG.</p>
                            </div>
                        </div>
                        <button type="button" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 px-4 py-2 rounded-md font-medium text-sm transition-colors shadow-sm">
                            Pilih Foto
                        </button>
                    </div>
                </div>

                <hr class="border-gray-200 mb-6">

                <!-- tombol buat laporan -->
                <div class="flex justify-end gap-3">
                    <a href="/laporan" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 px-6 py-2.5 rounded-md font-medium text-sm transition-colors shadow-sm">
                        Batal
                    </a>
                    <button type="button" class="bg-[#1a4731] hover:bg-[#123422] text-white px-6 py-2.5 rounded-md font-medium text-sm transition-colors shadow-sm">
                        Kirim Laporan
                    </button>
                </div>

            </form>
        </div>

    </main>

    <!-- dropdown -->
    <script>
        const dataRuangan = {
            'biru': ['Ruang Kuliah B.302', 'Ruang Dosen', 'Toilet Sayap Barat'],
            'baru': ['Perpustakaan', 'Ruang Rapat Lt. 2', 'Lobi Utama'],
            'abu': ['Lab RPL', 'Ruang Diskusi', 'Lab iMac']
        };

        const dataFasilitas = {
            'Ruang Kuliah B.302': ['AC / Pendingin', 'Proyektor', 'Kursi & Meja'],
            'Ruang Dosen': ['AC / Pendingin', 'Meja Dosen', 'Stopkontak'],
            'Toilet Sayap Barat': ['Kran Air', 'Pintu', 'Lampu'],
            'Perpustakaan': ['AC / Pendingin', 'Proyektor', 'Sound System'],
            'Ruang Rapat Lt. 2': ['AC / Pendingin', 'Smart TV', 'Meja Rapat'],
            'Lobi Utama': ['Lampu', 'Sofa', 'Tanaman'],
            'Lab RPL': ['AC / Pendingin', 'Meja Baca', 'Lampu'],
            'Ruang Diskusi': ['AC / Pendingin', 'Papan Tulis', 'Meja'],
            'Lab iMac': ['AC / Pendingin', 'Komputer', 'Wifi']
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