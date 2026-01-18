<x-admin.layout>
    <div class="bg-white rounded-lg shadow-lg p-8 max-w-3xl">
        <h1 class="text-3xl font-bold mb-2"> Tambah Project Baru</h1>
        <p class="text-gray-600 mb-8">Isi form di bawah untuk menambahkan proyek baru ke portofolio Amalia</p>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="/admin/projects" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- Project Title --}}
            <div>
                <label class="block text-gray-700 font-semibold mb-2">
                    📝 Nama Project <span class="text-red-500">*</span>
                </label>
                <input type="text" name="title" value="{{ old('title', $exampleProject['title'] ?? '') }}" 
                       placeholder="Contoh: E-Commerce Platform, Task Management App" 
                       required class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition">
                <small class="text-gray-500 mt-1 block">Nama project yang sedang atau sudah dikerjakan</small>
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-gray-700 font-semibold mb-2">
                     Deskripsi <span class="text-red-500">*</span>
                </label>
                <textarea name="description" rows="5" placeholder="Jelaskan apa yang project ini lakukan, fitur-fitur yang ada, teknologi yang digunakan..." 
                          required class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition">{{ old('description', $exampleProject['description'] ?? '') }}</textarea>
                <small class="text-gray-500 mt-1 block">Deskripsi yang detail akan membantu visitor memahami project</small>
            </div>

            {{-- Category --}}
            <div>
                <label class="block text-gray-700 font-semibold mb-2">
                    🏆 Kategori <span class="text-red-500">*</span>
                </label>
                <input type="text" name="category" value="{{ old('category', $exampleProject['category'] ?? '') }}" 
                       placeholder="Contoh: Web Development, Mobile App, UI/UX Design, Backend API" 
                       required class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition">
                <small class="text-gray-500 mt-1 block">Kategorikan project untuk kemudahan pencarian</small>
            </div>

            {{-- Project Image --}}
            <div>
                <label class="block text-gray-700 font-semibold mb-2">
                    🎨 Gambar Project
                </label>
                <input type="file" name="image" accept="image/*" class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition">
                <small class="text-gray-500 mt-1 block">Upload screenshot/thumbnail project (Max 2MB). Format: JPG, PNG, GIF</small>
            </div>

            {{-- URLs --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        🌐 Website Project
                    </label>
                    <input type="url" name="url" value="{{ old('url', $exampleProject['url'] ?? '') }}" 
                           placeholder="https://example.com atau https://demo.example.com" 
                           class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition">
                    <small class="text-gray-500 mt-1 block">Link ke website project yang live (opsional)</small>
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        💻 GitHub Repository
                    </label>
                    <input type="url" name="github_url" value="{{ old('github_url', $exampleProject['github_url'] ?? '') }}" 
                           placeholder="https://github.com/username/project-name" 
                           class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition">
                    <small class="text-gray-500 mt-1 block">Link ke repository GitHub (opsional)</small>
                </div>
            </div>

            {{-- Completion Date --}}
            <div>
                <label class="block text-gray-700 font-semibold mb-2">
                    📅 Tanggal Selesai
                </label>
                <input type="date" name="completed_at" value="{{ old('completed_at', $exampleProject['completed_at'] ?? '') }}" 
                       class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition">
                <small class="text-gray-500 mt-1 block">Kapan project ini selesai? (opsional)</small>
            </div>

            {{-- Submit Buttons --}}
            <div class="flex space-x-4 pt-4 border-t">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition shadow-md">
                    ➕ Tambah Project
                </button>
                <a href="/admin/projects" class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-3 rounded-lg font-semibold transition">
                    🔙 Kembali
                </a>
            </div>
        </form>

        {{-- Info Box --}}
        <div class="mt-8 bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
            <p class="text-blue-900 text-sm"><strong>💡 Tips:</strong> Isi dengan data lengkap dan deskripsi yang detail supaya project terlihat menarik di halaman publik!</p>
        </div>
    </div>
</x-admin.layout>
