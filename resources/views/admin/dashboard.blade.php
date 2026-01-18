<x-admin.layout>
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-3xl font-bold mb-8">Admin Dashboard</h1>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-blue-500 text-white p-6 rounded-lg">
                <h3 class="text-lg font-semibold mb-2">Skills</h3>
                <p class="text-4xl font-bold">{{ $skillsCount }}</p>
            </div>
            <div class="bg-green-500 text-white p-6 rounded-lg">
                <h3 class="text-lg font-semibold mb-2">Projects</h3>
                <p class="text-4xl font-bold">{{ $projectsCount }}</p>
            </div>
            <div class="bg-purple-500 text-white p-6 rounded-lg">
                <h3 class="text-lg font-semibold mb-2">Contacts</h3>
                <p class="text-4xl font-bold">{{ $kontaksCount }}</p>
            </div>
        </div>

        <!-- Recent Projects -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold mb-4">Recent Projects</h2>
            <div class="bg-white rounded-lg overflow-hidden shadow">
                <table class="w-full">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left">Title</th>
                            <th class="px-6 py-3 text-left">Category</th>
                            <th class="px-6 py-3 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentProjects as $project)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-6 py-4">{{ $project->title }}</td>
                                <td class="px-6 py-4">{{ $project->category }}</td>
                                <td class="px-6 py-4">
                                    <a href="/admin/projects/{{ $project->id }}/edit" class="text-blue-500 hover:underline">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-gray-500">No projects yet</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Skills -->
        <div>
            <h2 class="text-2xl font-bold mb-4">Recent Skills</h2>
            <div class="bg-white rounded-lg overflow-hidden shadow">
                <table class="w-full">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left">Name</th>
                            <th class="px-6 py-3 text-left">Category</th>
                            <th class="px-6 py-3 text-left">Level</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentSkills as $skill)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-6 py-4">{{ $skill->name }}</td>
                                <td class="px-6 py-4">{{ $skill->category }}</td>
                                <td class="px-6 py-4">
                                    <div class="w-48 bg-gray-200 rounded-full h-2">
                                        <div class="bg-blue-500 h-2 rounded-full" style="width: {{ $skill->level }}%"></div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-gray-500">No skills yet</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin.layout>
