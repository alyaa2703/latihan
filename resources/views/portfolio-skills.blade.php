@extends('components.layout', ['title' => 'My Skills'])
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
@section('content')
<x-header title="My Skills" subtitle="Technical expertise and proficiencies" />

<div class="max-w-7xl mx-auto px-4 py-16">
    @php
        $skillsByCategory = $skills->groupBy('category');
    @endphp

    @forelse($skillsByCategory as $category => $categorySkills)
        <div class="mb-16">
            <h2 class="text-4xl font-bold mb-8 text-gray-800 border-b-4 border-blue-500 pb-3 inline-block">{{ $category }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-8">
                @foreach($categorySkills as $skill)
                    <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300 p-7 card-hover">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-2xl font-bold text-gray-800">{{ $skill->name }}</h3>
                            <span class="text-base font-bold text-blue-600 bg-blue-100 px-3 py-1 rounded-full">{{ $skill->level }}%</span>
                        </div>
                        
                        <div class="w-full bg-gray-200 rounded-full h-4 mb-4 overflow-hidden shadow-sm">
                            <div class="bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500 h-4 rounded-full transition-all duration-500" style="width: {{ $skill->level }}%"></div>
                        </div>
                        
                        @if($skill->description)
                            <p class="text-gray-700 text-base leading-relaxed">{{ $skill->description }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="text-center py-12">
            <p class="text-gray-500 text-lg">No skills added yet.</p>
        </div>
    @endforelse
</div>
@endsection
