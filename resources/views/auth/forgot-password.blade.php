@extends('layouts.auth')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-sky-400 via-teal-400 to-emerald-300 flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-sm">
        <!-- Card Container -->
        <div class="bg-white/20 backdrop-blur-md border border-white/40 rounded-3xl p-6 shadow-2xl">
            
            <!-- Icon -->
            <div class="flex justify-center mb-6">
                <div class="w-16 h-16 rounded-full bg-white/30 border-2 border-white/50 flex items-center justify-center">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>

            <!-- Heading -->
            <h1 class="text-2xl font-bold text-white text-center mb-2">Reset Password</h1>
            <p class="text-white/90 text-center mb-6 text-sm">Enter your email to receive a password reset link</p>

            <!-- Status Message -->
            @if (session('status'))
                <div class="bg-green-500/30 text-white text-sm px-4 py-2 rounded-lg mb-4 backdrop-blur-sm border border-white/30">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Error Messages -->
            @if($errors->any())
                <div class="bg-red-500/30 text-white text-sm px-4 py-2 rounded-lg mb-4 backdrop-blur-sm border border-white/30">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-white font-semibold mb-2 text-sm">Email Address</label>
                    <input type="email" id="email" name="email" required autocomplete="off"
                           value="{{ old('email') }}"
                           placeholder="Your email address"
                           class="w-full px-4 py-2.5 bg-white/20 text-white placeholder-white/60 border border-white/40 rounded-xl focus:outline-none focus:ring-2 focus:ring-white/50 focus:border-transparent backdrop-blur-sm transition">
                </div>

                <!-- Submit Button -->
                <button type="submit"
                        class="w-full bg-teal-600 hover:bg-teal-700 text-white font-bold py-2.5 rounded-xl shadow-lg transition duration-200 text-base mt-4">
                    Send Reset Link
                </button>
            </form>

            <!-- Back to Login Link -->
            <p class="text-center text-white/90 mt-6 text-sm">
                <a href="{{ route('login') }}" class="text-white font-semibold underline hover:opacity-80 transition">
                    Back to Login
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
