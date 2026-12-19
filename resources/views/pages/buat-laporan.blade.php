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
                        <label class="block text-sm font-semibold text-gray-800 mb-2">Gedung <span @class(['text-[#1a4731]', 'font-bold' => true])>*</span> </label>
                        <div class="relative">
                            <select id="gedung" name="gedung" required class="bg-white border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full p-3 appearance-none text-gray-600">
                                <option value="" disabled selected>Pilih Gedung</option>
                                @foreach (array_keys($daftarFasilitas) as $namaGedung)
                                    <option value="{{ $namaGedung }}" @selected(old('gedung', request('gedung')) === (string) $namaGedung)>{{ $namaGedung }}</option>
                                @endforeach
                                <option value="__other__" data-other="true">Other</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-800 mb-2">Ruangan <span @class(['text-[#1a4731]', 'font-bold' => true])>*</span> </label>
                        <div class="relative">
                            <select id="ruangan" name="ruangan" required class="bg-white border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full p-3 appearance-none text-gray-600">
                                <option value="" disabled selected>Pilih Ruangan</option>
                                @foreach ($daftarFasilitas as $namaGedung => $ruangan)
                                    @foreach (array_keys($ruangan) as $namaRuangan)
                                        <option value="{{ $namaRuangan }}" data-gedung="{{ $namaGedung }}"
                                            @selected(old('gedung', request('gedung')) === (string) $namaGedung && old('ruangan', request('ruangan')) === (string) $namaRuangan)>{{ $namaRuangan }} · {{ $namaGedung }}</option>
                                    @endforeach
                                @endforeach
                                <option value="__other__" data-other="true">Other</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="fasilitas" class="block text-sm font-semibold text-gray-800 mb-2">Fasilitas <span @class(['text-[#1a4731]', 'font-bold' => true])>*</span> </label>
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

                <div id="gedung-lainnya" class="mb-5" hidden>
                    <label for="gedung-manual" class="block text-sm font-semibold text-gray-800 mb-2">nama Bangunan <span @class(['text-[#1a4731]', 'font-bold' => true])>*</span></label>
                    <input type="text" id="gedung-manual" name="gedung" maxlength="255" disabled class="bg-white border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full p-3" placeholder="Masukkan nama Bangunan">
                </div>

                <div id="ruangan-lainnya" class="mb-5" hidden>
                    <label for="ruangan-manual" class="block text-sm font-semibold text-gray-800 mb-2">nama Ruangan <span @class(['text-[#1a4731]', 'font-bold' => true])>*</span></label>
                    <input type="text" id="ruangan-manual" name="ruangan" maxlength="255" disabled class="bg-white border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full p-3" placeholder="Masukkan nama Ruangan">
                </div>

                <div id="fasilitas-lainnya" class="mb-5" hidden>
                    <label for="fasilitas-manual" class="block text-sm font-semibold text-gray-800 mb-2">Fasilitas <span @class(['text-[#1a4731]', 'font-bold' => true])>*</span></label>
                    <input type="text" id="fasilitas-manual" name="jenis_fasilitas" maxlength="255" disabled class="bg-white border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full p-3" placeholder="Masukkan nama fasilitas">
                </div>

                <!-- judul -->
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-gray-800 mb-2">Judul Keluhan <span @class(['text-[#1a4731]', 'font-bold' => true])>*</span></label>
                    <input type="text" name="judul" value="{{ old('judul') }}" required class="bg-white border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full p-3" placeholder="Contoh: AC tidak dingin">
                </div>

                <!-- desc -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-800 mb-2">Deskripsi <span @class(['text-[#1a4731]', 'font-bold' => true])>*</span></label>
                    <textarea name="deskripsi" rows="4" required class="bg-white border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full p-3 resize-none" placeholder="Jelaskan kendala yang terjadi, kapan mulai terlihat, dan dampaknya.">{{ old('deskripsi') }}</textarea>
                </div>

                <!-- up foto -->
                <div class="mb-8">
                    <label class="block text-sm font-semibold text-gray-800 mb-2">Foto <span @class(['text-[#1a4731]', 'font-bold' => true])>*</span></label>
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
        const daftarFasilitas = {{ Js::from($daftarFasilitas) }};
        const ruanganTerpilih = {{ Js::from(old('ruangan', request('ruangan'))) }};
        const fasilitasTerpilih = {{ Js::from(old('jenis_fasilitas')) }};

        const gedungSelect = document.getElementById('gedung');
        const ruanganSelect = document.getElementById('ruangan');
        const fasilitasSelect = document.getElementById('fasilitas');
        const gedungTerpilih = {{ Js::from(old('gedung', request('gedung'))) }};

        function pilihOther(select) {
            return select.selectedOptions[0]?.dataset.other === 'true';
        }

        function aturInputManual(select, terpilih = null) {
            const input = document.getElementById(select.id + '-manual');
            const lainnya = document.getElementById(select.id + '-lainnya');

            if (typeof terpilih === 'string' && terpilih && !select.value && !select.disabled) {
                select.querySelector('[data-other]').selected = true;
                input.value = terpilih;
            }

            const manual = pilihOther(select);
            lainnya.hidden = !manual;
            input.disabled = !manual;
            input.required = manual;
            select.name = manual ? '' : input.name;
        }

        function isiPilihan(select, placeholder, pilihan, induk, terpilih) {
            const defaultOption = new Option(placeholder, '', true, true);
            defaultOption.disabled = true;
            select.replaceChildren(defaultOption);
            select.disabled = !induk.value;
            select.classList.toggle('text-gray-400', select.disabled);
            document.getElementById(select.id + '-manual').value = '';

            if (induk.value) {
                pilihan.forEach(nilai => select.add(new Option(nilai, nilai, false, nilai === terpilih)));
                const pilihanManual = new Option('Other', '__other__');
                pilihanManual.dataset.other = 'true';
                select.add(pilihanManual);
                if (pilihan.length === 0 && !terpilih) {
                    pilihanManual.selected = true;
                }
            }

            aturInputManual(select, terpilih);
        }

        function isiFasilitas(terpilih = null) {
            const fasilitas = pilihOther(ruanganSelect) ? [] : daftarFasilitas[gedungSelect.value]?.[ruanganSelect.value] ?? [];
            isiPilihan(fasilitasSelect, 'Pilih Fasilitas', fasilitas, ruanganSelect, terpilih);
        }

        gedungSelect.addEventListener('change', function() {
            aturInputManual(gedungSelect);
            const gedungRuangan = ruanganSelect.selectedOptions[0]?.dataset.gedung;
            if (gedungRuangan && gedungRuangan !== gedungSelect.value) {
                ruanganSelect.selectedIndex = 0;
                ruanganSelect.dispatchEvent(new Event('change'));
            }
            isiFasilitas();
        });

        ruanganSelect.addEventListener('change', function() {
            const gedung = ruanganSelect.selectedOptions[0]?.dataset.gedung;
            if (gedung && gedung !== gedungSelect.value) {
                gedungSelect.value = gedung;
                gedungSelect.dispatchEvent(new Event('change'));
            }
            aturInputManual(ruanganSelect);
            isiFasilitas();
        });
        fasilitasSelect.addEventListener('change', () => aturInputManual(fasilitasSelect));

        aturInputManual(gedungSelect, gedungTerpilih);
        aturInputManual(ruanganSelect, ruanganTerpilih);
        isiFasilitas(fasilitasTerpilih);
    </script>
</body>
</html>
