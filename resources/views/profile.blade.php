@extends('layouts.auth')

@section('content')
    <div class="max-w-3xl mx-auto mt-12">

        <div class="bg-white rounded-lg shadow-lg w-full overflow-hidden">

            <div class="px-6 py-4 bg-gradient-to-r from-sky-400 to-teal-400 text-white text-center">
                <h2 class="text-xl font-semibold">Profile</h2>
            </div>

            <div class="p-6">

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- UPDATE PROFILE: form is a responsive 2-column grid (avatar left, fields right) --}}
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data"
                      class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                    @csrf
                    @method('PUT')

                    {{-- Left column: Avatar & Change Photo --}}
                    <div class="flex flex-col items-center text-center">
                        @if($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}"
                                 class="w-36 h-36 rounded-full object-cover border-4 border-indigo-200 mb-4">
                        @else
                            <div class="w-36 h-36 rounded-full bg-indigo-100 flex items-center justify-center border-4 border-indigo-200 mb-4">
                                <span class="text-5xl text-indigo-500">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            </div>
                        @endif

                        <div>
                            <label for="avatar" class="cursor-pointer inline-flex items-center gap-2 px-4 py-2 bg-indigo-100 text-indigo-600 rounded hover:bg-indigo-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7M16 3v4M8 3v4m4 4v6"/></svg>
                                Change Photo
                            </label>
                            <input type="file" id="avatar" name="avatar" accept="image/*" class="hidden" onchange="document.getElementById('file-name').textContent = this.files[0] ? this.files[0].name : ''">
                            <p id="file-name" class="text-sm text-gray-500 mt-2 truncate w-40 mx-auto"></p>
                            @error('avatar')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mt-6 text-sm text-gray-600">
                            <div class="font-medium text-gray-800">{{ $user->name }}</div>
                            <div class="truncate">{{ $user->email }}</div>
                        </div>
                    </div>

                    {{-- Right column: Editable fields --}}
                    <div>
                        <div class="mb-4">
                            <label class="block text-sm text-gray-500 mb-1">Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                   class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            @error('name')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm text-gray-500 mb-1">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                   class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            @error('email')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex gap-3">
                            <button type="submit" class="flex-1 px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                                Update Profile
                            </button>
                            <a href="{{ route('settings') }}" class="px-4 py-2 bg-gray-100 rounded text-sm text-gray-700 self-center">Settings</a>
                        </div>
                    </div>
                </form>

                {{-- Logout button placed under the grid, aligned right on medium screens --}}
                <div class="mt-6 md:flex md:justify-end">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">Sign out</button>
                    </form>
                </div>

            </div>
        </div>
    </div>
@endsection
