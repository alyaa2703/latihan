<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <style>
        /* Animasi lembut naik */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fadeUp {
            animation: fadeUp 0.9s ease-out forwards;
        }

        /* Background lembut */
        .bg-skill {
            background: linear-gradient(135deg, #faf5ff, #fdf4ff, #eef2ff);
        }

        /* Card skill */
        .skill-card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 5px 15px rgba(139, 92, 246, 0.15);
            transition: all 0.3s ease;
        }

        .skill-card:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 25px rgba(139, 92, 246, 0.25);
        }

        /* Progress bar */
        .bar {
            height: 0.9rem;
            border-radius: 9999px;
            transition: width 1s ease-out;
        }
    </style>

    <div class="min-h-screen flex flex-col items-center justify-center bg-skill p-8 fadeUp">

        {{-- Judul --}}
        <h1 class="text-4xl font-extrabold text-sky-500 mb-6 drop-shadow-sm">
            Keahlian Saya
        </h1>

        {{-- Deskripsi --}}
        <p class="text-gray-700 max-w-3xl text-center leading-relaxed text-lg mb-6">
            Berikut beberapa keahlian yang saya kuasai dan sering saya gunakan dalam project pribadi maupun latihan:
        </p>

        {{-- List / Skill Bar --}}
        <div class="max-w-3xl w-full space-y-4">

            {{-- Skill 1 --}}
            <div class="skill-card p-4">
                <p class="text-gray-800 font-semibold">HTML & CSS</p>
                <div class="w-full bg-gray-300 rounded-full h-4 mt-1">
                    <div class="bar bg-blue-600" style="width: 80%;"></div>
                </div>
            </div>

            {{-- Skill 2 --}}
            <div class="skill-card p-4">
                <p class="text-gray-800 font-semibold">JavaScript</p>
                <div class="w-full bg-gray-300 rounded-full h-4 mt-1">
                    <div class="bar bg-yellow-500" style="width: 70%;"></div>
                </div>
            </div>

            {{-- Skill 3 --}}
            <div class="skill-card p-4">
                <p class="text-gray-800 font-semibold">PHP & Laravel</p>
                <div class="w-full bg-gray-300 rounded-full h-4 mt-1">
                    <div class="bar bg-green-600" style="width: 65%;"></div>
                </div>
            </div>

            {{-- Skill 4 --}}
            <div class="skill-card p-4">
                <p class="text-gray-800 font-semibold">Python & IoT</p>
                <div class="w-full bg-gray-300 rounded-full h-4 mt-1">
                    <div class="bar bg-purple-600" style="width: 60%;"></div>
                </div>
            </div>

            {{-- Skill 5 --}}
            <div class="skill-card p-4">
                <p class="text-gray-800 font-semibold">Game Development (Greenfoot)</p>
                <div class="w-full bg-gray-300 rounded-full h-4 mt-1">
                    <div class="bar bg-red-600" style="width: 55%;"></div>
                </div>
            </div>

        </div>

        <p class="text-gray-700 max-w-3xl text-center leading-relaxed text-lg mt-6 fadeUp">
            Keahlian ini terus saya kembangkan dengan belajar mandiri, membuat project pribadi, dan mencoba hal-hal baru di dunia teknologi.
        </p>

        {{-- Navigasi Tombol --}}
        <div class="mt-8 flex flex-wrap justify-center gap-4 fadeIn">
            <a href="/" class="px-5 py-2 rounded-full bg-blue-200 text-blue-800 font-semibold hover:bg-blue-300 transition">Home</a>
            <a href="/about" class="px-5 py-2 rounded-full bg-blue-200 text-blue-800 font-semibold hover:bg-blue-300 transition">Tentang Saya</a>
            <a href="/hobi" class="px-5 py-2 rounded-full bg-blue-200 text-blue-800 font-semibold hover:bg-blue-300 transition">Hobi</a>
            <a href="/kontak" class="px-5 py-2 rounded-full bg-blue-200 text-blue-800 font-semibold hover:bg-blue-300 transition">Kontak</a>
        </div>
    </div>
</x-layout>
