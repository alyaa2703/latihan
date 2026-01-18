<x-admin.layout>
    <div class="bg-white rounded-lg shadow-lg p-8 max-w-2xl">
        <h1 class="text-3xl font-bold mb-8">Edit Skill</h1>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="/admin/skills/{{ $skill->id }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Skill Name</label>
                <input type="text" name="name" value="{{ old('name', $skill->name) }}" required class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Category</label>
                <input type="text" name="category" value="{{ old('category', $skill->category) }}" required class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Level (1-100)</label>
                <input type="number" name="level" value="{{ old('level', $skill->level) }}" min="1" max="100" required class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Description</label>
                <textarea name="description" rows="4" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">{{ old('description', $skill->description) }}</textarea>
            </div>

            <div class="flex space-x-4">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold">
                    Update Skill
                </button>
                <a href="/admin/skills" class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-2 rounded-lg font-semibold">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-admin.layout>
