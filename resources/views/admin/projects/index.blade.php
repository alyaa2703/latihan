<x-admin.layout>
    <div class="bg-white rounded-lg shadow-lg p-8">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold"><i class="bi bi-kanban"></i> Project Management</h1>
                <p class="text-gray-600 mt-1">Kelola semua proyek Amalia di sini</p>
            </div>
            <a href="/admin/projects/create" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold shadow-md transition">
                <i class="bi bi-plus-circle"></i> Tambah Project Baru
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6">
                 {{ session('success') }}
            </div>
        @endif

        @if($projects->isEmpty())
            <div class="text-center py-12 bg-gray-50 rounded-lg">
                <p class="text-gray-500 text-lg">Belum ada project. Klik tombol "Tambah Project Baru" untuk memulai!</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($projects as $project)
                    <div class="border-2 border-gray-200 rounded-xl overflow-hidden hover:shadow-lg transition-shadow duration-300 card-hover">
                        {{-- Image Section --}}
                        <div class="relative h-48 overflow-hidden bg-gray-100">
                            @if($project->image)
                                <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-gray-300 to-gray-400 flex items-center justify-center">
                                    <span class="text-gray-500 text-center">
                                        <div class="text-3xl mb-2"><i class="bi bi-image"></i></div>
                                        Belum ada gambar
                                    </span>
                                </div>
                            @endif
                        </div>
                        
                        {{-- Content Section --}}
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <h3 class="text-2xl font-bold text-gray-800">{{ $project->title }}</h3>
                                    <p class="text-gray-600 text-sm mt-1">{{ Str::limit($project->description, 120) }}</p>
                                </div>
                            </div>

                            {{-- Category Badge --}}
                            <div class="mb-3">
                                <span class="inline-block bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">
                                    <i class="bi bi-tags"></i> {{ $project->category }}
                                </span>
                            </div>

                            {{-- URLs Section --}}
                            <div class="mb-4 space-y-2 text-sm">
                                @if($project->url)
                                    <p class="text-gray-700">
                                        <strong><i class="bi bi-link-45deg"></i> Live:</strong> 
                                        <a href="{{ $project->url }}" target="_blank" class="text-blue-600 hover:underline truncate inline-block max-w-xs">
                                            {{ parse_url($project->url, PHP_URL_HOST) }}
                                        </a>
                                    </p>
                                @endif
                                @if($project->github_url)
                                    <p class="text-gray-700">
                                        <strong><i class="bi bi-github"></i> GitHub:</strong> 
                                        <a href="{{ $project->github_url }}" target="_blank" class="text-blue-600 hover:underline truncate inline-block max-w-xs">
                                            {{ parse_url($project->github_url, PHP_URL_HOST) }}
                                        </a>
                                    </p>
                                @endif
                            </div>

                            {{-- Date Section --}}
                            @if($project->completed_at)
                                <p class="text-gray-500 text-xs mb-4">
                                    <i class="bi bi-calendar-check"></i> Selesai: <strong>{{ $project->completed_at->format('d M Y') }}</strong>
                                </p>
                            @endif

                            {{-- Action Buttons --}}
                            <div class="flex space-x-3 pt-4 border-t">
                                <a href="/admin/projects/{{ $project->id }}/edit" class="flex-1 text-center bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form method="POST" action="/admin/projects/{{ $project->id }}" class="flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus project ini? Tindakan ini tidak bisa dibatalkan!')" class="w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Summary Section --}}
            <div class="mt-8 grid grid-cols-3 gap-4">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-center">
                    <p class="text-3xl font-bold text-blue-600"><i class="bi bi-kanban"></i> {{ $projects->count() }}</p>
                    <p class="text-gray-600 text-sm">Total Projects</p>
                </div>
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 text-center">
                    <p class="text-3xl font-bold text-green-600"><i class="bi bi-check-circle"></i> {{ $projects->whereNotNull('completed_at')->count() }}</p>
                    <p class="text-gray-600 text-sm">Selesai</p>
                </div>
                <div class="bg-purple-50 border border-purple-200 rounded-lg p-4 text-center">
                    <p class="text-3xl font-bold text-purple-600"><i class="bi bi-grid-3x3-gap"></i> {{ $projects->groupBy('category')->count() }}</p>
                    <p class="text-gray-600 text-sm">Kategori</p>
                </div>
            </div>
        @endif
    </div>
</x-admin.layout>
