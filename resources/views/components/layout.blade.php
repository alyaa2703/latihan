<!doctype html>
<html lang="en" class="h-full bg-gray-300">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    {{-- Vite untuk CSS dan JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Font dan Alpine.js --}}
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        /* Simple animation utilities */
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideInRight { from { opacity: 0; transform: translateX(18px); } to { opacity: 1; transform: translateX(0); } }
        .animate-fadeInUp { animation: fadeInUp 560ms ease-out forwards; }
        .animate-slideInRight { animation: slideInRight 560ms ease-out forwards; }
        .card-hover { transition: transform 200ms ease, box-shadow 200ms ease; }
        .card-hover:hover { transform: translateY(-6px) scale(1.02); box-shadow: 0 20px 40px rgba(2,6,23,0.12); }
        .opacity-init { opacity: 0; }
    </style>

    {{-- Judul halaman dinamis --}}
    <title>{{ $title ?? 'Aplikasi Laravel' }}</title>
</head>
<body class="h-full">

    <div class="min-h-full">
        {{-- Komponen navbar --}}
        <x-navbar />

        {{-- Komponen header --}}
        <x-header>
            {{ $title ?? 'Tanpa Judul' }}
        </x-header>

        {{-- Konten utama --}}
        <main>
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                @isset($slot)
                    {{ $slot }}
                @else
                    @yield('content')
                @endisset
            </div>
        </main>
    </div>

    {{-- Optional: Tailwind Elements jika digunakan --}}
    {{-- <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script> --}}

</body>
</html>