<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Akun - Modul Ajar</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-[#DFDAFF] via-[#F7F4FA] to-[#FCE4EC] text-ink antialiased flex flex-col">
    <header class="w-full max-w-md mx-auto px-4 pt-6 flex items-center justify-between">
        <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-2 min-h-[42px] px-4 rounded-full bg-white/85 border border-white text-xs font-semibold text-ink shadow-sm hover:bg-white transition-colors">
            <x-icon name="chevron-left" class="w-4 h-4 text-[#4F46E5]" />
            <span>Kembali ke Beranda</span>
        </a>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-8">
        <div class="w-full max-w-md rounded-[28px] bg-white border border-white/90 p-7 sm:p-8 shadow-mockup">
            {{ $slot }}
        </div>
    </main>
</body>
</html>
