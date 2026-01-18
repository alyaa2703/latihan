<x-admin.layout>
    <div class="bg-white rounded-lg shadow-lg p-8 max-w-2xl">
        <h1 class="text-3xl font-bold mb-8">Edit Profile</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="/admin/profile/update" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Title</label>
                <input type="text" name="title" value="{{ old('title', $profile->title) }}" placeholder="e.g., Web Developer" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Bio</label>
                <textarea name="bio" rows="3" placeholder="Short bio..." class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">{{ old('bio', $profile->bio) }}</textarea>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">About</label>
                <textarea name="about" rows="5" placeholder="Full about section..." class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">{{ old('about', $profile->about) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Lokasi</label>
                    <input type="text" name="lockasi" value="{{ old('lokasi', $profile->lokasi) }}" placeholder="City, Country" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Phone</label>
                    <input type="tel" name="phone" value="{{ old('phone', $profile->phone) }}" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
                </div>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Website</label>
                <input type="url" name="website" value="{{ old('website', $profile->website) }}" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Profile Image</label>
                @if($profile->profile_image)
                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $profile->profile_image) }}" alt="Profile" class="w-32 h-32 rounded-lg object-cover">
                    </div>
                @endif
                <input type="file" name="profile_image" accept="image/*" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
                <small class="text-gray-500">Max 2MB (Leave empty to keep current)</small>
            </div>

            <div class="flex space-x-4">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold">
                    Update Profile
                </button>
                <a href="/admin/dashboard" class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-2 rounded-lg font-semibold">
                    Back
                </a>
            </div>
        </form>
    </div>
</x-admin.layout>
