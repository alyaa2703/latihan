<x-admin.layout>
    <div class="bg-white rounded-lg shadow-lg p-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold"><i class="bi bi-lightning-charge"></i> Skills Management</h1>
            <a href="/admin/skills/create" class="bg-pink-500 hover:bg-pink-600 text-white px-6 py-2 rounded-lg font-semibold">
                <i class="bi bi-plus-circle"></i> Add New Skill
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-pink-100">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-pink-800">Icon</th>
                        <th class="px-6 py-3 text-left font-semibold text-pink-800">Name</th>
                        <th class="px-6 py-3 text-left font-semibold text-pink-800">Category</th>
                        <th class="px-6 py-3 text-left font-semibold text-pink-800">Level</th>
                        <th class="px-6 py-3 text-left font-semibold text-pink-800">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($skills as $skill)
                        <tr class="border-b hover:bg-pink-50 transition">
                            <td class="px-6 py-4 text-2xl">
                                @php
                                    $iconMap = [
                                        'Laravel' => '💎',
                                        'PHP' => '🐘',
                                        'Python' => '🐍',
                                        'JavaScript' => '📝',
                                        'TypeScript' => '📘',
                                        'React' => '⚛️',
                                        'Vue' => '💚',
                                        'Angular' => '🔴',
                                        'Node.js' => '🟢',
                                        'Express' => '⚡',
                                        'MySQL' => '🗄️',
                                        'PostgreSQL' => '🐘',
                                        'MongoDB' => '🍃',
                                        'Redis' => '🔴',
                                        'Linux' => '🐧',
                                        'Windows' => '🪟',
                                        'Docker' => '🐳',
                                        'Git' => '📦',
                                        'HTML' => '📄',
                                        'CSS' => '🎨',
                                        'TailwindCSS' => '🌊',
                                        'Bootstrap' => '📱',
                                        'Figma' => '🎭',
                                        'Photoshop' => '🖼️',
                                        'SEO' => '📊',
                                        'REST API' => '🔌',
                                        'GraphQL' => '📈',
                                        'AWS' => '☁️',
                                        'Firebase' => '🔥',
                                        'Penetration Testing' => '🔓',
                                        'Network Security' => '🔒',
                                        'Cybersecurity' => '🛡️',
                                    ];
                                    $skillName = $skill->name;
                                    $icon = $iconMap[$skillName] ?? '💻';
                                @endphp
                                {{ $icon }}
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-800">{{ $skill->name }}</td>
                            <td class="px-6 py-4">
                                <span class="bg-pink-100 text-pink-800 px-3 py-1 rounded-full text-sm font-semibold">
                                    {{ $skill->category }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="w-32 bg-gray-200 rounded-full h-3">
                                    <div class="bg-gradient-to-r from-pink-400 to-pink-600 h-3 rounded-full" style="width: {{ $skill->level }}%"></div>
                                </div>
                                <span class="text-sm text-gray-600 font-semibold">{{ $skill->level }}%</span>
                            </td>
                            <td class="px-6 py-4 space-x-2">
                                <a href="/admin/skills/{{ $skill->id }}/edit" class="inline-block bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded transition">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form method="POST" action="/admin/skills/{{ $skill->id }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Are you sure?')" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded transition">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">No skills found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin.layout>
