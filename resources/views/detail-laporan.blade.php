<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Fasilitas - KampusCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f8f9f4] text-gray-800 font-sans antialiased min-h-screen">

    <x-header active="laporan" />

    <!-- main -->
    <main class="w-full max-w-4xl mx-auto px-6 py-8">
        
        <!-- header halaman -->
        <div class="mb-6">
            <p class="text-sm text-gray-500 mb-2">
                <a href="/laporan" class="hover:text-[#1a4731] transition-colors">Laporan Fasilitas</a> 
                <span class="mx-1">/</span> 
                <span class="text-gray-900 font-medium">Detail Laporan</span>
            </p>
            <h1 class="text-3xl font-bold text-gray-900">Detail Laporan</h1>
        </div>

        <!-- kotak tengah -->
        <div class="bg-white border border-gray-200 rounded-lg p-8 shadow-sm">
            
            <!-- header laporan -->
            <div class="mb-6">
                <div class="flex justify-between items-start mb-3">
                    <div class="text-xs text-gray-500 font-medium">
                        #LAP-2026-084
                    </div>
                    <span class="bg-[#f0fdf4] text-green-700 text-xs font-semibold px-3 py-1.5 rounded-md flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 bg-green-600 rounded-full"></span> Selesai
                    </span>
                </div>

                <h2 class="text-2xl font-bold text-gray-900 mb-2">AC Lab RPL Tidak Dingin</h2>
                <p class="text-sm text-gray-500 mb-6 flex items-center gap-2">
                    <span>Gedung E</span>
                    <span class="text-[8px]">&bull;</span>
                    <span>Labolatorium RPL</span>
                    <span class="text-[8px]">&bull;</span>
                    <span>AC</span>
                </p>

                <hr class="border-gray-200">
            </div>

            <!-- deskripsi laporan -->
            <div class="mb-6">
                <h3 class="text-sm font-semibold text-gray-800 mb-3">Deskripsi Keluhan</h3>
                <p class="text-sm text-gray-700 leading-relaxed">
                    Unit AC hanya mengeluarkan angin hangat sejak pukul 12.40 WIB saat kelas penuh, sehingga ruangan terasa pengap.
                </p>
            </div>

            <!-- respons pengelola kampus -->
            <div class="bg-[#f8f9fa] border border-gray-200 rounded-lg p-5 mb-8">
                <div class="flex justify-between items-center mb-3">
                    <div class="flex items-center gap-2 text-sm font-bold text-[#1a4731]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        Respons Pengelola Kampus
                    </div>
                    <span class="text-xs text-gray-500">5 Des 2026, 15:20</span>
                </div>
                
                <p class="text-sm text-gray-700 mb-4">
                    Tim teknisi telah membersihkan filter evaporator dan mengisi ulang freon R32. Suhu ruang kembali stabil di 21°C.
                </p>

                <div>
                    <p class="text-xs font-medium text-gray-700 mb-2">Foto Bukti Perbaikan</p>
                    <div class="bg-[#f0f2f5] border border-gray-200 rounded-lg h-48 flex items-center justify-center">
                        <p class="text-sm text-gray-500">Pratinjau foto belum tersedia</p>
                    </div>
                </div>
            </div>

            <!-- tindak lanjut pelapor -->
            <div>
                <div class="flex justify-between items-end mb-3">
                    <h3 class="text-lg font-bold text-gray-900">Tindak Lanjut Pelapor</h3>
                    <span class="text-xs font-medium text-gray-500">1 dari 2 digunakan</span>
                </div>

                <div class="bg-[#f8f9fa] border border-gray-200 rounded-lg p-4 mb-5">
                    <p class="text-sm text-gray-700">
                        <span class="font-semibold text-gray-900">Anda (7 Des, 13:00):</span> Terima kasih, AC sudah dingin kembali.
                    </p>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-800 mb-2">Kirim Tanggapan Tambahan (Maks. 1x lagi)</label>
                    <input type="text" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-[#1a4731] focus:border-[#1a4731] block w-full p-3" placeholder="Tulis konfirmasi atau kendala lanjutan jika perbaikan belum tuntas...">
                </div>

                <div class="flex justify-end">
                    <button class="bg-[#1a4731] hover:bg-[#123422] text-white px-6 py-2.5 rounded-md font-medium text-sm transition-colors shadow-sm">
                        Kirim Tindak Lanjut
                    </button>
                </div>
            </div>

        </div>

    </main>
</body>
</html>