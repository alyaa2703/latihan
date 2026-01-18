<x-admin.layout>
    <div class="bg-white rounded-lg shadow-lg p-8 max-w-3xl">
        <h1 class="text-3xl font-bold mb-2">📦 Edit Project</h1>
        <p class="text-gray-600 mb-8">Update informasi project: "{{ $project->title }}"</p>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="/admin/projects/{{ $project->id }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Project Title --}}
            <div>
                <label class="block text-gray-700 font-semibold mb-2">
                    📝 Nama Project <span class="text-red-500">*</span>
                </label>
                <input type="text" name="title" value="{{ old('title', $project->title) }}" required class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition">
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-gray-700 font-semibold mb-2">
                     Deskripsi <span class="text-red-500">*</span>
                </label>
                <textarea name="description" rows="5" required class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition">{{ old('description', $project->description) }}</textarea>
                <small class="text-gray-500 mt-1 block">Jelaskan fitur dan teknologi yang digunakan</small>
            </div>

            {{-- Category --}}
            <div>
                <label class="block text-gray-700 font-semibold mb-2">
                    🏆 Kategori <span class="text-red-500">*</span>
                </label>
                <input type="text" name="category" value="{{ old('category', $project->category) }}" required class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition">
            </div>

            {{-- Project Image --}}
            <div>
                <label class="block text-gray-700 font-semibold mb-2">
                    🎨 Gambar Project
                </label>
                @if($project->image)
                    <div class="mb-4 bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 mb-2">Gambar saat ini:</p>
                        <img src="{{ asset('storage/' . $project->image) }}" alt="Current" class="max-w-xs rounded-lg shadow">
                    </div>
                @endif
                <input type="file" name="image" accept="image/*" class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition">
                <small class="text-gray-500 mt-1 block">Kosongkan jika tidak ingin mengganti gambar</small>
            </div>

            {{-- URLs --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        🌐 Website Project
                    </label>
                    <input type="url" name="url" value="{{ old('url', $project->url) }}" placeholder="https://example.com" class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition">
                    <small class="text-gray-500 mt-1 block">Link ke website project</small>
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        💻 GitHub Repository
                    </label>
                    <input type="url" name="github_url" value="{{ old('github_url', $project->github_url) }}" placeholder="https://github.com/..." class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition">
                    <small class="text-gray-500 mt-1 block">Link ke source code</small>
                </div>
            </div>

            {{-- Completion Date --}}
            <div>
                <label class="block text-gray-700 font-semibold mb-2">
                    📅 Tanggal Selesai
                </label>
                <input type="date" name="completed_at" value="{{ old('completed_at', $project->completed_at?->format('Y-m-d')) }}" class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition">
                <small class="text-gray-500 mt-1 block">Kapan project ini selesai</small>
            </div>

            {{-- Submit Buttons --}}
            <div class="flex space-x-4 pt-4 border-t">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition shadow-md">
                    💾 Simpan
                </button>
                <a href="/admin/projects" class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-3 rounded-lg font-semibold transition">
                    🔙 Kembali
                </a>
            </div>
        </form>
    </div>
</x-admin.layout>
