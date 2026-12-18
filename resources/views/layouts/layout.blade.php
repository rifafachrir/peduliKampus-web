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

    @yield('content')
</body>
</html>
