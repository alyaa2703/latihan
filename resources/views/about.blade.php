<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <style>
        /* Animasi Fade In Up */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeInUp { animation: fadeInUp 0.8s ease-out forwards; }

        /* Kartu Info */
        .info-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0px 4px 8px rgba(100, 86, 255, 0.08);
        }
        .info-card:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0px 8px 18px rgba(146, 114, 255, 0.15);
        }

        /* Ikon */
        .icon {
            width: 22px;
            height: 22px;
            vertical-align: middle;
            margin-right: 8px;
            display: inline-block;
        }

        /* Hover Image */
        img:hover {
            box-shadow: 0 0 15px rgba(167, 139, 250, 0.5);
        }
    </style>

    <div class="min-h-screen bg-gradient-to-b from-indigo-100 via-violet-50 to-pink-100 py-12 px-4">

        {{-- Container Utama --}}
        <div class="max-w-3xl mx-auto bg-white/85 backdrop-blur-sm shadow-lg rounded-2xl p-8 animate-fadeInUp border border-violet-300/40">

            {{-- Foto Profil --}}
            <div class="flex flex-col items-center text-center mb-8">
                <img src="{{ asset('img/amel.jpg') }}" alt="Foto Profil"
                     class="w-32 h-32 rounded-full border-4 border-violet-300 shadow-md object-cover mb-4 hover:scale-105 transition-transform duration-300">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Amalia Fitri</h1>
            </div>

            {{-- Tentang Saya --}}
            <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b-4 border-violet-400 inline-block pb-2">
                Tentang Saya
            </h2>

            <div class="grid md:grid-cols-2 gap-6 mb-4">
                {{-- Kolom Kiri --}}
                <div class="text-gray-700 text-base leading-relaxed">
                    <p class="mb-4">
                        Halo! Saya <span class="text-violet-700 font-medium">Amalia Fitri</span>, suka belajar hal baru, berkreasi, dan mengeksplor dunia digital serta desain web dengan cara saya sendiri.
                    </p>
                    <p class="mb-4">
                        Melalui website ini, saya berbagi pengalaman, tulisan, dan karya dengan harapan dapat menginspirasi pengunjung.
                    </p>
                   <p class="mb-4">
   						 Saya suka mencoba hal baru di bidang teknologi, menulis, dan kreativitas visual. Bagi saya, setiap ide sederhana punya potensi besar jika dikembangkan dengan ketekunan dan rasa ingin tahu.
					</p>

                    <p class="mt-4 text-gray-800">
                        Semoga tulisan dan pengalaman saya memberikan inspirasi dan dampak positif bagi yang membaca.
                    </p>
                </div>

                {{-- Kolom Kanan --}}
                <div class="info-card bg-gradient-to-br from-pink-100 to-indigo-100 border border-violet-300 rounded-xl p-5 shadow-md">
                    <h3 class="text-lg font-semibold text-violet-700 mb-3">Fakta Singkat</h3>
                    <ul class="space-y-2 text-gray-700 text-sm font-medium">
                        <li>🎓 Mahasiswa D3 Teknik Komputer</li>
                        <li>💡 Membuat Website dan desain</li>
                        <li>🧠 Selalu ingin belajar hal baru</li>
                        <li>🎮 Pernah membuat game dengan Greenfoot</li>
                        <li>🌷 Percaya bahwa setiap hari membawa peluang baru</li>
                    </ul>

                    <h3 class="text-lg font-semibold text-violet-700 mt-5 mb-3">💌 Kontak</h3>
                    <div class="space-y-2 text-sm text-gray-700">
                        {{-- Instagram --}}
                        <a href="https://www.instagram.com/amlftrii__" target="_blank"
                           class="flex items-center gap-3 p-3 rounded-lg hover:bg-pink-50 transition">
                            <img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" alt="Instagram Icon" class="w-8 h-8">
                            <div>
                                <p class="text-sm text-gray-500">Instagram</p>
                                <p class="font-semibold text-pink-700">@amlftrii__</p>
                            </div>
                        </a>

                        {{-- WhatsApp --}}
                        <a href="https://wa.me/6281513967471" target="_blank"
                           class="flex items-center gap-3 p-3 rounded-lg hover:bg-green-50 transition">
                            <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" alt="WhatsApp Icon" class="w-8 h-8">
                            <div>
                                <p class="text-sm text-gray-500">WhatsApp</p>
                                <p class="font-semibold text-green-700">Chat via WhatsApp</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Kutipan Penutup --}}
            <p class="text-center text-gray-500 text-sm mt-10 italic">
                “Kreativitas dimulai dari rasa ingin tahu dan keberanian untuk mencoba.”
            </p>
        </div>

        {{-- Navigasi Tombol --}}
        <div class="mt-8 flex flex-wrap justify-center gap-4 animate-fadeInUp">
            <a href="/" class="px-5 py-2 rounded-full bg-blue-200 text-blue-800 font-semibold hover:bg-blue-300 transition">Home</a>
            <a href="/hobi" class="px-5 py-2 rounded-full bg-blue-200 text-blue-800 font-semibold hover:bg-blue-300 transition">Hobi</a>
            <a href="/skills" class="px-5 py-2 rounded-full bg-blue-200 text-blue-800 font-semibold hover:bg-blue-300 transition">Keahlian</a>
            <a href="/kontak" class="px-5 py-2 rounded-full bg-blue-200 text-blue-800 font-semibold hover:bg-blue-300 transition">Kontak</a>
        </div>

    </div>
</x-layout>
