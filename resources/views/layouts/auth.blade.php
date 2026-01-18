<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Login' }}</title>

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        html, body {
            height: 100%;
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-sky-400 via-teal-400 to-emerald-300 flex items-center justify-center">

    <main class="w-full max-w-md px-6">
        {{-- Tampilkan judul hanya jika bukan di halaman login --}}
        @if(!request()->is('login'))
            <div class="mb-6 text-center">
                <h1 class="text-white text-2xl font-semibold drop-shadow">
                    Welcome to My Personal Website
                </h1>
            </div>
        @endif

        {{-- Global flash message --}}
        @if(session('status'))
            <div class="mb-4 rounded border border-green-200 bg-green-50 p-3 text-sm text-green-800">
                {{ session('status') }}
            </div>
        @endif

        {{-- Konten halaman (login, register, dsb) --}}
        @yield('content')
    </main>

</body>
</html>
