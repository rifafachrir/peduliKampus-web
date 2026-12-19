@props(['page', 'title'])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | PeduliKampus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white font-sans text-[#151715] antialiased">
    <main class="mx-auto w-full max-w-[980px] px-3 pb-8 pt-4 sm:px-6 sm:pb-10 sm:pt-6">
        <h1 class="mb-4 text-center text-2xl font-medium tracking-tight sm:mb-5 sm:text-5xl">
            Welcome to PeduliKampus
        </h1>

        <div class="grid overflow-hidden rounded-lg border border-[#e5e7e4] md:min-h-[512px] md:grid-cols-[minmax(0,5fr)_minmax(0,7fr)] md:grid-rows-[1fr_auto]">
            <header class="bg-[#014529] p-4 text-white sm:p-8 md:col-start-1 md:row-start-1">
                <div class="flex items-center gap-3 text-lg font-semibold">
                    <span class="grid size-8 sm:size-9 place-items-center rounded bg-white text-[#014529]">
                        <x-icon name="brand" />
                    </span>
                    PeduliKampus
                </div>

                <h2 class="mt-3 text-xl font-bold leading-snug sm:mt-6 sm:text-2xl lg:text-[28px]">
                    Portal Fasilitas &amp; <br class="hidden md:block">Lost &amp; Found Kampus
                </h2>
                <p class="mt-2 text-sm leading-relaxed text-[#c1dacb]">
                    Satu akun terverifikasi untuk mahasiswa, dosen, staf, dan pengelola kampus dalam menjaga kenyamanan lingkungan belajar.
                </p>
            </header>

            <section class="min-w-0 p-4 sm:p-8 md:col-start-2 md:row-span-2 md:row-start-1" aria-labelledby="page-title">
                @if ($page === 'verify-email')
                    <div class="border-b border-[#e2e5e0] text-sm font-semibold text-[#014529]">
                        <span class="inline-flex min-h-11 items-center border-b-2 border-[#014529] md:min-h-0 md:pb-3">Verifikasi Email</span>
                    </div>
                @else
                    <nav aria-label="Akses akun" class="flex flex-wrap gap-x-5 border-b border-[#e2e5e0] text-sm">
                        <a href="{{ url('/login') }}"
                           @if ($page === 'login') aria-current="page" @endif
                           class="inline-flex min-h-11 items-center border-b-2 border-transparent md:min-h-0 md:pb-3 font-semibold text-[#535953] hover:text-[#014529] aria-[current=page]:border-[#014529] aria-[current=page]:text-[#014529]">
                            Masuk
                        </a>
                        <a href="{{ url('/register') }}"
                           @if ($page === 'register') aria-current="page" @endif
                           class="inline-flex min-h-11 items-center border-b-2 border-transparent md:min-h-0 md:pb-3 font-semibold text-[#535953] hover:text-[#014529] aria-[current=page]:border-[#014529] aria-[current=page]:text-[#014529]">
                            Daftar Akun
                        </a>
                    </nav>
                @endif

                <h2 id="page-title" class="mt-4 text-xl font-bold sm:mt-6 sm:text-2xl">{{ $title }}</h2>

                {{ $slot }}
            </section>

            <aside aria-label="Info KampusCare" class="bg-[#014529] p-4 sm:p-8 md:col-start-1 md:row-start-2 md:self-stretch md:content-end md:pt-0">
                <ul class="space-y-3 text-sm leading-snug text-[#c1dacb]">
                    <li class="flex items-start gap-3">
                        <x-icon name="shield" class="mt-0.5" />
                        <span>Verifikasi email institusi menjaga validitas laporan dan forum.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <x-icon name="bell" class="mt-0.5" />
                        <span>Notifikasi langsung saat pengelola merespons atau barang ditemukan.</span>
                    </li>
                </ul>
            </aside>
        </div>
    </main>
</body>
</html>
