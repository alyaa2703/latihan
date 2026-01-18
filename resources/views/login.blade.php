@extends('layouts.auth')
@section('content')
<div class="min-h-screen bg-gradient-to-br from-sky-400 via-teal-400 to-emerald-300 flex items-center justify-center px-4 py-8 relative overflow-hidden">
    <!-- Decorative Planet -->
    <div class="absolute top-10 right-10 opacity-20">
        <div class="relative w-32 h-32">
            <div class="absolute inset-0 rounded-full bg-gradient-to-br from-teal-200 to-cyan-100 shadow-lg"></div>
            <div class="absolute inset-4 rounded-full bg-teal-300/40"></div>
            <div class="absolute top-0 left-1/4 w-3 h-3 rounded-full bg-teal-600/60 shadow-md"></div>
            <div class="absolute bottom-1/4 right-0 w-4 h-4 rounded-full bg-cyan-400/50 shadow-md"></div>
        </div>
    </div>

    <!-- Decorative Planet 2 -->
    <div class="absolute bottom-20 left-5 opacity-15">
        <div class="relative w-24 h-24">
            <div class="absolute inset-0 rounded-full bg-gradient-to-br from-cyan-300 to-teal-200 shadow-lg"></div>
            <div class="absolute inset-3 rounded-full bg-cyan-400/30"></div>
        </div>
    </div>

    <div class="w-full max-w-xs relative z-10">
        <!-- Card Container -->
        <div class="bg-white/20 backdrop-blur-xl rounded-2xl p-5 shadow-2xl border border-white/30">
            
            <!-- User Icon -->
            <div class="flex justify-center mb-4">
                <div class="w-14 h-14 rounded-full bg-gradient-to-br from-cyan-200 to-teal-300 flex items-center justify-center shadow-lg">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                </div>
            </div>

            <!-- Heading -->
            <h1 class="text-xl font-bold text-white text-center mb-1">Welcome to My Personal Website</h1>
            <p class="text-white/90 text-center mb-4 text-xs">Silakan login untuk melanjutkan</p>

            <!-- Error Messages -->
            @if($errors->any())
                <div class="bg-red-400/50 text-white text-xs px-3 py-2 rounded-lg mb-4 backdrop-blur-sm border border-red-300/40">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form -->
            <form action="{{ url('/login') }}" method="POST" class="space-y-3">
                @csrf

                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-white font-semibold mb-1 text-xs">Email</label>
                    <input type="email" id="email" name="email" required autocomplete="off"
                           value="{{ old('email') }}"
                           placeholder="Masukkan email anda"
                           class="w-full px-3 py-2 bg-white/15 text-white placeholder-white/60 border border-white/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-white/50 focus:border-transparent backdrop-blur-sm transition text-sm">
                </div>

                <!-- Password Field -->
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <label for="password" class="block text-white font-semibold text-xs">Password</label>
                        <a href="#" class="text-white/70 text-xs hover:text-white transition">Lupa?</a>
                    </div>
                    <input type="password" id="password" name="password" required autocomplete="off"
                           placeholder="Masukkan password"
                           class="w-full px-3 py-2 bg-white/15 text-white placeholder-white/60 border border-white/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-white/50 focus:border-transparent backdrop-blur-sm transition text-sm">
                </div>

                <!-- Remember Checkbox -->
                <div class="flex items-center">
                    <input type="checkbox" id="remember" name="remember" class="w-3 h-3 rounded border-white/40 bg-white/15 text-teal-600 focus:ring-2 focus:ring-white/50">
                    <label for="remember" class="ml-2 text-white/70 text-xs">Ingat saya</label>
                </div>

                <!-- Login Button -->
                <button type="submit"
                        class="w-full bg-teal-600 hover:bg-teal-700 text-white font-bold py-2 rounded-lg shadow-lg transition duration-200 text-sm mt-3">
                    Login
                </button>
            </form>

            <!-- Sign Up Link -->
            <p class="text-center text-white/70 mt-4 text-xs">
                Belum punya akun? <span class="font-semibold hover:text-white transition cursor-pointer">Daftar di sini</span>
            </p>
        </div>
    </div>
</div>
@endsection
