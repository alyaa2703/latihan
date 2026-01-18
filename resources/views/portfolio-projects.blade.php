@extends('components.layout', ['title' => 'My Projects'])

@section('content')
<x-header title="My Projects" subtitle="Showcase of my best work" />

<div class="max-w-7xl mx-auto px-4 py-16">
    @if($projects->isEmpty())
        <div class="text-center py-12">
            <p class="text-gray-500 text-lg">No projects added yet.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($projects as $index => $project)
                <article class="bg-white rounded-xl overflow-hidden shadow-sm card-hover opacity-init" style="animation-delay: {{ ($index % 6) * 80 }}ms;" data-animate>
                    <div class="h-48 overflow-hidden">
                        @if($project->image)
                            <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover transform transition-transform duration-500 hover:scale-105">
                        @else
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-500">No Image</span>
                            </div>
                        @endif
                    </div>

                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-xl font-semibold text-gray-800">{{ $project->title }}</h3>
                            <span class="text-sm font-medium text-blue-700 bg-blue-100 px-2 py-1 rounded-full">{{ $project->category }}</span>
                        </div>

                        <p class="text-gray-600 mb-4 text-sm">{{ Str::limit($project->description, 140) }}</p>

                        <div class="flex items-center space-x-3">
                            @if($project->url)
                                <a href="{{ $project->url }}" target="_blank" class="text-white bg-blue-600 hover:bg-blue-700 px-3 py-2 rounded-md text-sm font-medium transition">🔗 View</a>
                            @endif
                            @if($project->github_url)
                                <a href="{{ $project->github_url }}" target="_blank" class="text-gray-800 bg-gray-100 hover:bg-gray-200 px-3 py-2 rounded-md text-sm font-medium transition">💻 Code</a>
                            @endif
                        </div>

                        @if($project->completed_at)
                            <p class="text-gray-400 text-xs mt-4">Completed: {{ $project->completed_at->format('M d, Y') }}</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>

{{-- Simple script to trigger animations on load/scroll for elements with data-animate --}}
<script>
    document.addEventListener('DOMContentLoaded', function(){
        const els = document.querySelectorAll('[data-animate]');
        els.forEach((el, i) => {
            setTimeout(() => {
                el.classList.remove('opacity-init');
                el.classList.add('animate-fadeInUp');
            }, i * 90);
        });
    });
</script>
@endsection
