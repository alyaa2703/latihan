<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fadeIn {
            animation: fadeIn 1s ease-out forwards;
        }

        .hobi-card {
            background: linear-gradient(135deg, #f9e8ff, #e8f0ff);
            border-left: 6px solid #8b5cf6;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease-in-out, box-shadow 0.3s ease;
        }

        .hobi-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 14px rgba(139, 92, 246, 0.3);
        }

        .nav-link {
            background: linear-gradient(135deg, #8b5cf6, #ec4899);
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            background: linear-gradient(135deg, #ec4899, #8b5cf6);
            transform: scale(1.07);
        }
    </style>

    <div class="min-h-screen bg-gradient-to-br from-indigo-100 via-pink-50 to-purple-100 flex flex-col items-center justify-center py-10 px-6">

        <div class="max-w-4xl fadeIn text-center">

            {{-- Judul --}}
            <h1 class="text-5xl font-extrabold text-purple-700 mb-4 tracking-tight">
                Hobi Saya 
            </h1>
            <p class="text-gray-700 text-lg leading-relaxed max-w-2xl mx-auto">
                Di sela kesibukan belajar dan mengerjakan proyek, saya selalu meluangkan waktu untuk menyalurkan hobi.
                Bagi saya, hobi bukan sekadar hiburan tapi juga sumber energi, inspirasi, dan ide-ide segar untuk terus berkembang.
            </p>
        </div>

        {{-- Kartu Hobi --}}
        <div class="mt-10 grid md:grid-cols-2 gap-6 max-w-4xl w-full fadeIn">
            <div class="hobi-card p-6 rounded-xl text-left">
                <h2 class="text-xl font-semibold text-purple-700">🎨 Mendesain Website</h2>
                <p class="text-gray-700 mt-2">Saya suka membuat tampilan web sederhana dengan sentuhan warna yang lembut dan elegan.</p>
            </div>

            <div class="hobi-card p-6 rounded-xl text-left">
                <h2 class="text-xl font-semibold text-pink-700">🎤 Bernyanyi</h2>
                <p class="text-gray-700 mt-2">Bernyanyi membantu saya menenangkan pikiran dan mengekspresikan emosi secara positif.</p>
            </div>

           <div class="hobi-card p-6 rounded-xl text-left">
             <h2 class="text-xl font-semibold text-green-700">🌿 Melihat Pemandangan</h2>
             <p class="text-gray-700 mt-2">
                  Saya suka menikmati keindahan alam mulai dari langit sore, pepohonan hijau, hingga suasana tenang yang membuat hati damai.
             </p>
            </div>

            <div class="hobi-card p-6 rounded-xl text-left">
                <h2 class="text-xl font-semibold text-teal-700">💻 Eksplor Teknologi</h2>
                <p class="text-gray-700 mt-2">Menjelajahi hal-hal baru di bidang teknologi menjadi cara saya belajar dan bereksperimen.</p>
            </div>
        </div>

        <p class="text-gray-700 max-w-2xl text-center mt-10 leading-relaxed fadeIn">
            Dengan menjalani hobi-hobi ini, saya belajar menyeimbangkan waktu antara dunia akademik dan kreativitas.
            Setiap aktivitas memberi pelajaran baru dan perjalanan saya menuju versi diri yang lebih baik. 🌸
        </p>

        {{-- Navigasi Tombol --}}
        <div class="mt-8 flex flex-wrap justify-center gap-4 fadeIn">
            <a href="/" class="px-5 py-2 rounded-full bg-blue-200 text-blue-800 font-semibold hover:bg-blue-300 transition">Home</a>
            <a href="/about" class="px-5 py-2 rounded-full bg-blue-200 text-blue-800 font-semibold hover:bg-blue-300 transition">Tentang Saya</a>
            <a href="/skills" class="px-5 py-2 rounded-full bg-blue-200 text-blue-800 font-semibold hover:bg-blue-300 transition">Keahlian</a>
            <a href="/kontak" class="px-5 py-2 rounded-full bg-blue-200 text-blue-800 font-semibold hover:bg-blue-300 transition">Kontak</a>
        </div>

    </div>
</x-layout>
