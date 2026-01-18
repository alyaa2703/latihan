@extends('layouts.auth')

@section('content')
    <div class="bg-white rounded-lg shadow-lg w-full overflow-hidden">
    <div class="px-6 py-4 bg-gradient-to-r from-sky-400 to-teal-400 text-white text-center">
            <h2 class="text-xl font-semibold">Settings</h2>
        </div>

        <div class="p-8">
            @if($errors->any())
                <div class="bg-red-50 text-red-700 p-3 rounded mb-4">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="settingsForm" action="{{ route('settings.update') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" required value="{{ old('email', $user->email) }}"
                           class="w-full border border-gray-200 px-3 py-2 rounded" />
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 mb-1">Current Password <span class="text-sm text-gray-500">(required to change email or password)</span></label>
                    <input type="password" name="current_password" id="current_password" class="w-full border border-gray-200 px-3 py-2 rounded" />
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 mb-1">New Password</label>
                    <input type="password" name="password" id="password" class="w-full border border-gray-200 px-3 py-2 rounded" />
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 mb-1">Confirm New Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="w-full border border-gray-200 px-3 py-2 rounded" />
                </div>

                <div id="clientError" class="hidden mb-4 text-red-700 bg-red-50 p-2 rounded"></div>

                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">Save changes</button>
            </form>

            <script>
                (function(){
                    const form = document.getElementById('settingsForm');
                    const pw = document.getElementById('password');
                    const pwc = document.getElementById('password_confirmation');
                    const clientError = document.getElementById('clientError');

                    form.addEventListener('submit', function(e){
                        // If new password is provided, ensure confirmation matches
                        if (pw.value.trim() !== '') {
                            if (pw.value !== pwc.value) {
                                e.preventDefault();
                                clientError.textContent = 'New password and confirmation do not match.';
                                clientError.classList.remove('hidden');
                                return;
                            }
                        }

                        // hide client error if any
                        clientError.classList.add('hidden');
                    });
                })();
            </script>

        </div>
    </div>
@endsection
