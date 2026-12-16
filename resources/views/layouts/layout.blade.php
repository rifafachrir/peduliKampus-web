<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Peta Kampus') | KampusCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="min-h-screen bg-[#f8faf5] text-[#202420]">
    <x-header :active="$__env->yieldContent('active', '')"/>

    @if (session('logout_success'))
        <div x-data="{ visible: true }" x-show="visible"
            class="fixed inset-x-4 top-4 z-50 flex items-center justify-between gap-3 rounded-lg border border-emerald-200 bg-emerald-50 py-2 pl-4 pr-2 text-emerald-900 shadow-lg sm:left-auto sm:w-80">
            <p role="status" class="text-sm font-semibold">Berhasil logout.</p>
            <button type="button" x-on:click="visible = false" aria-label="Tutup notifikasi logout"
                class="grid h-10 w-10 shrink-0 place-items-center rounded-md text-xl hover:bg-emerald-100">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @yield('content')
</body>
</html>
