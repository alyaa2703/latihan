<x-layout>
    <x-slot:title>{{ $title ?? 'Portfolio' }}</x-slot:title>

    <style>
        /* Simple fade-in for the card */
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(12px);} to { opacity:1; transform: translateY(0);} }
        .animate-fadeInUp { animation: fadeInUp 0.6s ease-out forwards; }
    </style>

    <div class="min-h-screen bg-gray-100 py-12 px-4">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                {{-- Kolom Kiri: Foto --}}
                <div class="flex flex-col items-center text-center">
                    @if(file_exists(public_path('img/amel.jpg')))
                        <img src="{{ asset('img/amel.jpg') }}" alt="Amalia Fitri"
                             class="w-40 h-40 rounded-full border-4 border-purple-300 shadow-lg object-cover mb-4 hover:scale-105 transition-transform duration-300">
                    @else
                        <img src="{{ asset('img/amalia.svg') }}" alt="Amalia Fitri (fallback)"
                             class="w-40 h-40 rounded-full border-4 border-purple-300 shadow-lg object-cover mb-4">
                    @endif
                    <h2 class="text-3xl font-bold text-gray-800 mb-2">Amalia Fitri</h2>
                    <p class="text-gray-600">Aku Amalia — mahasiswa, pembelajar, dan pembuat konten kreatif.</p>
                </div>

                {{-- Kolom Kanan: Teks --}}
                <div>
                    <h1 class="text-4xl font-bold text-gray-800 mb-6">Halo, aku Amalia 👋</h1>
                    <p class="text-lg text-gray-700 mb-4 leading-relaxed">
                        Aku Amalia Fitri. Suka belajar hal baru, membuat proyek web, dan bereksperimen dengan desain. Aku sedang menekuni dunia pengembangan web menggunakan Laravel dan TailwindCSS.
                    </p>
                    <p class="text-gray-700 mb-4 leading-relaxed">
                        Di sini aku berbagi proyek, keterampilan, serta sedikit cerita tentang perjalanan belajarku. Kalau kamu mau berkolaborasi atau sekadar mengobrol, hubungi aku lewat kontak yang tersedia.
                    </p>
                    <p class="text-gray-700 italic leading-relaxed">
                        Kalimat singkat lainnya yang bisa dipakai: "Selamat datang di portofolio saya — semoga menginspirasi!"
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-layout>
