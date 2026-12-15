<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Fasilitas - KampusCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f8f9f4] text-gray-800 font-sans antialiased min-h-screen">

    <!-- navigation bar -->
    <nav class="bg-[#f8f9f4] border-b border-gray-200 px-4 py-3 flex items-center justify-between w-full">
        <!-- logo & menu -->
        <div class="flex items-center gap-10">
            <!-- logo -->
            <div class="flex items-center gap-2 font-bold text-xl text-[#123422]">
                <div class="bg-[#1a4731] text-white p-1.5 rounded-md">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                KampusCare
            </div>
            
            <!-- menu -->
            <div class="hidden md:flex gap-2 text-sm font-medium text-gray-600">
                <a href="#" class="px-4 py-2 hover:text-[#1a4731] transition-colors">Peta Kampus</a>
                <a href="#" class="px-4 py-2 bg-[#e6efe9] text-[#1a4731] rounded-md">Laporan Fasilitas</a>
                <a href="#" class="px-4 py-2 hover:text-[#1a4731] transition-colors">Lost & Found</a>
            </div>
        </div>

        <!-- profile, notif, logout -->
        <div class="flex items-center gap-3 text-sm">
            <!-- icon notif -->
            <button class="relative p-2 border border-gray-300 rounded-md bg-white hover:bg-gray-50 shadow-sm">
                <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                <span class="absolute -top-1.5 -right-1.5 bg-orange-500 text-white text-[10px] font-bold w-4 h-4 flex items-center justify-center rounded-full border border-white">3</span>
            </button>

            <!-- profile -->
            <div class="flex items-center gap-3 border border-gray-300 rounded-md px-3 py-1.5 bg-white shadow-sm cursor-pointer hover:bg-gray-50">
                <div class="bg-[#1a4731] text-white rounded-full w-8 h-8 flex items-center justify-center text-xs font-bold">FA</div>
                <div class="hidden sm:block text-left pr-2">
                    <p class="font-semibold text-xs text-gray-900 leading-tight">Farah Azzahra</p>
                    <p class="text-[10px] text-gray-500 leading-tight">Rekayasa Perangkat Lunak</p>
                </div>
            </div>

            <!-- logout -->
           
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                 <button class="p-2 border border-gray-300 rounded-md bg-white hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition-colors shadow-sm" title="Keluar">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                </button>
            </form>
        </div>
    </nav>

    <!-- main -->
    <main class="w-full max-w-7xl mx-auto px-6 py-8">
        
        <!-- header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div class="max-w-2xl">
                <h1 class="text-[28px] font-bold text-gray-900 mb-1.5 leading-tight">Laporan Keluhan Fasilitas Kampus</h1>
                <p class="text-gray-600 text-sm leading-relaxed">Laporkan kerusakan atau kendala ketersediaan fasilitas kampus. Laporan berstatus Selesai atau Ditolak akan disembunyikan otomatis setelah 30 hari.</p>
            </div>
            
            <!-- tombol buat laporan -->
            <button class="flex items-center gap-2 bg-[#1a4731] hover:bg-[#123422] text-white px-5 py-2.5 rounded-md font-medium text-sm transition-colors shadow-sm whitespace-nowrap">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Buat Laporan Fasilitas
            </button>
        </div>

    <!-- statistik -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mb-6 max-w-5xl mx-auto">
            
        <!-- aktif -->
        <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-600 mb-1">Laporan Aktif</p>
                <p class="text-3xl font-bold text-gray-900">12</p>
            </div>
            <div class="bg-[#f0fdf4] text-green-700 p-2.5 rounded-md">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
        </div>

        <!-- diproses -->
         <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-600 mb-1">Sedang Diproses</p>
                <p class="text-3xl font-bold text-gray-900">5</p>
            </div>
                <div class="bg-[#fff7ed] text-orange-600 p-2.5 rounded-md">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325
                    4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724
                    1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724
                    1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
            </div>

        <!-- selesai bulan ini -->
        <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-600 mb-1">Selesai Bulan Ini</p>
                 <p class="text-3xl font-bold text-gray-900">7</p>
              </div>
              <div class="bg-[#f0fdf4] text-[#1a4731] p-2.5 rounded-md">
                  <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
              </div>
        </div>
    </div>
        <!-- search bar & filter-->
        <div class="bg-white border border-gray-200 rounded-lg p-5 mb-6 shadow-sm w-full">
            <div class="flex flex-col gap-4">
                
                <!-- search bar -->
                <div class="w-full">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full pl-10 p-2.5" placeholder="Cari Laporan...">
                    </div>
                </div>

                <!-- dropdown -->
                <div class="grid grid-cols-3 gap-4">
                    
                    <!-- filter ruangan -->
                    <div class="w-full">
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Jenis Ruangan</label>
                        <select class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full p-2.5 appearance-none">
                            <option>Semua Ruangan</option>
                            <option>Ruang Kelas</option>
                            <option>Lab</option>
                        </select>
                    </div>

                    <!-- filter jenis fasilitas -->
                    <div class="w-full">
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Jenis Fasilitas</label>
                        <select class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full p-2.5 appearance-none">
                            <option>Semua Fasilitas</option>
                            <option>AC</option>
                            <option>Wifi</option>
                        </select>
                    </div>

                    <!-- filter status -->
                    <div class="w-full">
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Status Laporan</label>
                        <select class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full p-2.5 appearance-none">
                            <option>Semua Status</option>
                            <option>Menunggu</option>
                            <option>Diproses</option>
                            <option>Selesai</option>
                        </select>
                    </div>
                </div>

            </div>
        </div>

        <!-- daftar laporan -->
        <div class="space-y-4">
            
            <!-- laporan 1 -->
            <div class="bg-white border border-gray-200 rounded-lg p-5 shadow-sm mb-4">
                <!-- Header Card (ID, Tanggal, Badge Status) -->
                <div class="flex justify-between items-start mb-2">
                    <div class="flex items-center gap-2 text-xs text-gray-500 font-medium">
                        <span class="text-gray-900">#LAP-2026-084</span>
                        <span class="text-[8px]">&bull;</span>
                        <span>4 Des 2026</span>
                    </div>
                    <span class="bg-[#f0fdf4] text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 bg-green-600 rounded-full"></span> Selesai
                    </span>
                </div>

                <!-- judul & lokasi -->
                <h3 class="text-lg font-bold text-gray-900 mb-1">AC Ruang Kuliah B.302 Tidak Dingin</h3>
                <p class="text-xs text-gray-500 mb-3">Gedung Teknik Sipil &bull; Ruang Kuliah &bull; Pendingin Ruangan</p>

                <!-- deskripsi -->
                <p class="text-sm text-gray-700 mb-4">Unit AC hanya mengeluarkan angin hangat sejak pukul 09.00 WIB saat kelas penuh, sehingga ruangan terasa pengap.</p>

                <!-- footer -->
                <div class="border-t border-gray-100 pt-3 flex justify-between items-center mt-2">
                    <div class="flex items-center gap-2 text-xs text-gray-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Foto bukti perbaikan tersedia
                    </div>
                    <div class="text-xs font-medium text-gray-500">
                        Tindak lanjut: 1/2
                    </div>
                </div>
            </div>
        </div>
            <!-- laporan 2 -->
            <div class="bg-white border border-gray-200 rounded-lg p-5 shadow-sm mb-4">
                <div class="flex justify-between items-start mb-2">
                    <div class="flex items-center gap-2 text-xs text-gray-500 font-medium">
                        <span class="text-gray-900">#LAP-2026-089</span>
                        <span class="text-[8px]">&bull;</span>
                        <span>5 Des 2026</span>
                    </div>
                    <span class="bg-[#fff7ed] text-orange-700 text-xs font-semibold px-2.5 py-1 rounded-full flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 bg-orange-500 rounded-full"></span> Diproses
                    </span>
                </div>

                <h3 class="text-lg font-bold text-gray-900 mb-1">Proyektor Aula Rektorat Berkedip</h3>
                <p class="text-xs text-gray-500 mb-3">Gedung Rektorat Lt. 2 &bull; Aula &bull; Perangkat AV</p>
                <p class="text-sm text-gray-700 mb-4">Tampilan proyektor utama berkedip setiap 5 menit dan kabel HDMI di podium longgar saat seminar berlangsung.</p>

                <div class="border-t border-gray-100 pt-3 flex justify-between items-center mt-2">
                    <div class="text-xs text-gray-600">
                        Teknisi dijadwalkan hari ini pukul 14.00 WIB
                    </div>
                    <div class="text-xs font-medium text-gray-500">
                        Tindak lanjut: 0/2
                    </div>
                </div>
            </div>

            <!-- laporan 3 -->
            <div class="bg-white border border-gray-200 rounded-lg p-5 shadow-sm mb-4">
                <div class="flex justify-between items-start mb-2">
                    <div class="flex items-center gap-2 text-xs text-gray-500 font-medium">
                        <span class="text-gray-900">#LAP-2026-092</span>
                        <span class="text-[8px]">&bull;</span>
                        <span>6 Des 2026</span>
                    </div>
                    <span class="bg-gray-100 text-gray-700 text-xs font-semibold px-2.5 py-1 rounded-full flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 bg-gray-500 rounded-full"></span> Menunggu
                    </span>
                </div>

                <h3 class="text-lg font-bold text-gray-900 mb-1">Kran Wastafel Toilet Sayap Barat Bocor</h3>
                <p class="text-xs text-gray-500 mb-3">Perpustakaan Pusat Lt. 1 &bull; Area Umum &bull; Sanitasi</p>
                <p class="text-sm text-gray-700 mb-4">Kran air sebelah kanan terus menetes deras meski sudah diputar penuh sehingga lantai menjadi licin.</p>

                <div class="border-t border-gray-100 pt-3 flex justify-between items-center mt-2">
                    <div class="text-xs text-gray-600">
                        Estimasi respons pengelola maks. 7 hari
                    </div>
                    <div class="text-xs font-medium text-gray-500">
                        Tindak lanjut: 0/2
                    </div>
                </div>
            </div>

            <!-- laporan 4 -->
            <div class="bg-white border border-gray-200 rounded-lg p-5 shadow-sm mb-4">
                <div class="flex justify-between items-start mb-2">
                    <div class="flex items-center gap-2 text-xs text-gray-500 font-medium">
                        <span class="text-gray-900">#LAP-2026-071</span>
                        <span class="text-[8px]">&bull;</span>
                        <span>28 Nov 2026</span>
                    </div>
                    <span class="bg-[#fef2f2] text-red-700 text-xs font-semibold px-2.5 py-1 rounded-full flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span> Ditolak
                    </span>
                </div>

                <h3 class="text-lg font-bold text-gray-900 mb-1">Permintaan Penambahan Stopkontak Meja Dosen</h3>
                <p class="text-xs text-gray-500 mb-3">Lab Komputer 3 &bull; Laboratorium &bull; Kelistrikan</p>
                <p class="text-sm text-gray-700 mb-4">Mengajukan pemasangan 4 titik stopkontak baru di meja pengajar bagian depan lab.</p>

                <div class="border-t border-gray-100 pt-3 flex justify-between items-center mt-2">
                    <div class="text-xs text-red-600 font-medium">
                        Alasan penolakan terlampir
                    </div>
                    <div class="text-xs text-gray-500 font-medium">
                        Sembunyi dalam 21 hari
                    </div>
                </div>
            </div>

        <!-- page -->
        <div class="flex justify-center items-center mt-8 mb-4">
            <div class="flex items-center gap-1">
                <button class="px-3 py-1.5 border border-gray-300 rounded-md bg-white hover:bg-gray-50 text-gray-700 text-sm transition-colors">
                    &lsaquo;
                </button>
                <button class="px-3.5 py-1.5 border border-[#1a4731] rounded-md bg-[#1a4731] text-white font-medium text-sm">
                    1
                </button>
                <button class="px-3.5 py-1.5 border border-gray-300 rounded-md bg-white hover:bg-gray-50 text-gray-700 text-sm transition-colors">
                    2
                </button>
                <button class="px-3 py-1.5 border border-gray-300 rounded-md bg-white hover:bg-gray-50 text-gray-700 text-sm transition-colors">
                    &rsaquo;
                </button>
            </div>
        </div>
    </main>
</body>
</html>