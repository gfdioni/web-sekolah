<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'SMAK Santa Maria Malang' }}</title>
    <meta name="description" content="{{ $metaDescription ?? 'SMAK Santa Maria Malang – Sekolah Menengah Atas Katolik berkualitas di Malang' }}">

    <link rel="icon" href="/favicon.ico" sizes="any">

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="bg-white text-gray-900 font-sans antialiased">
    <x-navbar />

    <main>
        {{ $slot }}
    </main>

    <x-footer />

    @livewireScripts
</body>
</html>
