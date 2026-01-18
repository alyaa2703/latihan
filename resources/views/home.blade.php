<x-layout>
    <x-slot:title>{{ $title ?? 'Home' }}</x-slot:title>

    <style>
        /* Animasi lembut saat muncul */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        /* Efek hover lembut pada tombol */
        .btn-anim {
            @apply transition-transform duration-300 ease-out;
        }

        .btn-anim:hover {
            transform: scale(1.08) translateY(-3px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
        }

        /* Efek glow halus pada foto profil */
        .profile-img {
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        .profile-img:hover {
            transform: scale(1.05) rotate(2deg);
            box-shadow: 0 0 20px rgba(59, 130, 246, 0.4);
        }
    </style>

    <div class="min-h-screen bg-gradient-to-b from-sky-100 via-teal-100 to-emerald-100 flex flex-col items-center justify-center py-12 px-6 text-gray-800">
        <div class="bg-white/90 backdrop-blur-sm shadow-2xl rounded-2xl p-10 w-full max-w-3xl text-center animate-fadeInUp border border-slate-400/30">

            {{-- Foto Profil --}}
            <img src="{{ asset('img/amel.jpg') }}" 
                 alt="Foto Profil Amalia Fitri" 
                 class="profile-img w-32 h-32 rounded-full mx-auto mb-6 border-4 border-slate-400 object-cover shadow-md">

            {{-- Nama --}}
            <h1 class="text-4xl font-bold text-slate-800 mb-4 hover:text-slate-600 transition duration-300">
                Amalia Fitri
            </h1>

            {{-- Deskripsi Singkat --}}
            <p class="text-slate-700 leading-relaxed mb-8 text-lg animate-fadeInUp" style="animation-delay: 0.2s;">
                Halo! Saya Amalia Fitri, seorang mahasiswi D3 Teknik Komputer yang memiliki ketertarikan besar pada dunia 
                teknologi, pemrograman, dan Internet of Things (IoT). 
                Saya menikmati proses belajar tentang pengembangan perangkat keras maupun perangkat lunak, serta selalu bersemangat 
                mempelajari hal-hal baru yang dapat mengasah kemampuan saya. 
                <br><br>
                Saya senang membuat aplikasi, website, game, dan proyek IoT. Melalui website pribadi ini, saya berbagi hasil belajar, 
                pengalaman, serta berbagai proyek yang pernah saya kerjakan. 
                <br><br>
                Saya berharap setiap tulisan dan pengalaman yang saya bagikan dapat memberikan inspirasi serta dampak positif bagi siapa pun yang membacanya.
            </p>

            {{-- Tombol Navigasi --}}
            <div class="flex flex-wrap justify-center gap-4 animate-fadeInUp" style="animation-delay: 0.4s;">
                <a href="/about" class="btn-anim px-5 py-2 bg-sky-600 text-white rounded-lg hover:bg-sky-700 transition duration-200">
                    Tentang Saya
                </a>
                <a href="/skills" class="btn-anim px-5 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition duration-200">
                    Keahlian
                </a>
                <a href="/hobi" class="btn-anim px-5 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition duration-200">
                    Hobi Saya
                </a>
                <a href="/kontak" class="btn-anim px-5 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition duration-200">
                    Hubungi Saya
                </a>
            </div>
        </div>

        {{-- Projects Section --}}
        <div class="w-full max-w-6xl mt-20 animate-fadeInUp" style="animation-delay: 0.6s;">
            <h2 class="text-4xl font-bold text-slate-800 text-center mb-4">Latest Projects</h2>
            <p class="text-slate-700 text-center mb-12">Beberapa proyek terbaru yang telah saya kerjakan</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($projects->take(6) as $project)
                    <div class="bg-white/90 backdrop-blur-sm rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-shadow duration-300 border border-slate-300/30 card-hover group">
                        {{-- Project Image --}}
                        <div class="relative h-48 overflow-hidden bg-gradient-to-br from-slate-200 to-slate-300">
                            @if($project->image)
                                <img src="{{ asset('storage/' . $project->image) }}" 
                                     alt="{{ $project->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-400">
                                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        {{-- Project Info --}}
                        <div class="p-5">
                            <h3 class="text-xl font-bold text-slate-800 mb-2">{{ $project->title }}</h3>
                            <p class="text-slate-600 text-sm mb-4 line-clamp-2">{{ $project->description }}</p>
                            
                            {{-- Category Badge --}}
                            <div class="flex items-center justify-between mb-4">
                                <span class="inline-block bg-sky-100 text-sky-800 px-3 py-1 rounded-full text-xs font-semibold">
                                    {{ $project->category }}
                                </span>
                                @if($project->completed_at)
                                    <span class="text-xs text-slate-500">
                                        {{ $project->completed_at->format('M Y') }}
                                    </span>
                                @endif
                            </div>

                            {{-- Links --}}
                            <div class="flex gap-2">
                                @if($project->url)
                                    <a href="{{ $project->url }}" target="_blank" 
                                       class="flex-1 text-center px-3 py-2 bg-sky-600 hover:bg-sky-700 text-white text-sm rounded-lg transition duration-200">
                                        Live Demo
                                    </a>
                                @endif
                                @if($project->github_url)
                                    <a href="{{ $project->github_url }}" target="_blank" 
                                       class="flex-1 text-center px-3 py-2 bg-slate-700 hover:bg-slate-800 text-white text-sm rounded-lg transition duration-200">
                                        GitHub
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- View All Projects Button --}}
            <div class="text-center mt-12">
                <a href="/hobi" class="btn-anim px-8 py-3 bg-sky-600 text-white rounded-lg hover:bg-sky-700 transition duration-200 inline-block">
                    Lihat Semua Project
                </a>
            </div>
        </div>
    </div>
</x-layout>
