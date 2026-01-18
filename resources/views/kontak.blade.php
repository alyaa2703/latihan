<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <style>
        /* Animasi fade lembut */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fadeUp { animation: fadeUp 0.9s ease-out forwards; }

        /* Card utama */
        .card {
            background: linear-gradient(145deg, #fdfcff, #f5f3ff);
            box-shadow: 0 4px 12px rgba(147, 51, 234, 0.15);
            border: 1px solid rgba(147, 51, 234, 0.2);
        }

        /* Tombol kirim */
        .btn-send {
            background: linear-gradient(135deg, #8b5cf6, #d946ef);
            transition: all 0.3s ease;
        }
        .btn-send:hover {
            transform: scale(1.04);
            background: linear-gradient(135deg, #7c3aed, #ec4899);
        }

        /* Fokus input */
        input:focus, textarea:focus {
            border-color: #a855f7;
            box-shadow: 0 0 6px rgba(168, 85, 247, 0.3);
            outline: none;
        }
    </style>

    <div class="min-h-screen bg-gradient-to-br from-purple-50 via-pink-50 to-indigo-100 flex flex-col items-center justify-center py-12 px-6">

        {{-- Judul --}}
        <h1 class="text-4xl font-extrabold text-sky-500 mb-6 drop-shadow-sm">Kontak Saya 💌</h1>

        {{-- Card utama --}}
        <div class="max-w-xl w-full card rounded-2xl p-8 fadeUp">

            {{-- Alert sukses kirim --}}
            @if (session('success_kirim'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 shadow-sm">
                    {{ session('success_kirim') }}
                </div>
            @endif

            {{-- Alert sukses hapus --}}
            @if (session('success_hapus'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 shadow-sm">
                    {{ session('success_hapus') }}
                </div>
            @endif

            {{-- Form kirim pesan --}}
            <form action="/kontak/kirim" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-semibold mb-2 text-purple-700">Nama:</label>
                    <input type="text" name="nama" placeholder="Masukkan nama kamu" class="w-full border rounded-lg px-3 py-2 text-gray-800" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2 text-purple-700">Email:</label>
                    <input type="email" name="email" placeholder="Masukkan email kamu" class="w-full border rounded-lg px-3 py-2 text-gray-800" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2 text-purple-700">Pesan:</label>
                    <textarea name="pesan" rows="4" placeholder="Tulis pesan kamu di sini..." class="w-full border rounded-lg px-3 py-2 text-gray-800" required></textarea>
                </div>

                <button type="submit" class="btn-send text-white font-semibold w-full py-2 rounded-lg shadow-md">Kirim Pesan</button>
            </form>

            {{-- Flash data pesan terkirim --}}
            @if (session('nama'))
                <div id="flashData" class="mt-6 bg-white border rounded-xl p-4 shadow-sm">
                    <h2 class="text-lg font-semibold mb-2 text-purple-700">Pesan Terkirim 📩</h2>
                    <p><strong>Nama :</strong> {{ session('nama') }}</p>
                    <p><strong>Email :</strong> {{ session('email') }}</p>
                    <p><strong>Pesan :</strong> {{ session('pesan') }}</p>
                </div>
            @endif
        </div>

        {{-- Info tambahan --}}
        <div class="mt-10 bg-white rounded-2xl shadow-lg p-6 w-full max-w-md space-y-4 transition hover:shadow-xl fadeUp">

            {{-- Instagram --}}
            <a href="https://www.instagram.com/amlftrii__" target="_blank" class="flex items-center gap-3 p-3 rounded-lg hover:bg-pink-50 transition">
                <img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" alt="Instagram Icon" class="w-8 h-8">
                <div>
                    <p class="text-sm text-gray-500">Instagram</p>
                    <p class="font-semibold text-pink-700">@amlftrii__</p>
                </div>
            </a>

            {{-- WhatsApp --}}
            <a href="https://wa.me/6281513967471" target="_blank" class="flex items-center gap-3 p-3 rounded-lg hover:bg-green-50 transition">
                <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" alt="WhatsApp Icon" class="w-8 h-8">
                <div>
                    <p class="text-sm text-gray-500">WhatsApp</p>
                    <p class="font-semibold text-green-700">Chat via WhatsApp</p>
                </div>
            </a>
        </div>

        {{-- Pesan penutup --}}
        <p class="text-gray-600 text-center mt-8 max-w-xl leading-relaxed fadeUp">
            Setiap pesan dan ide yang datang akan selalu saya hargai.  
            Mari bertukar pikiran dan tumbuh bersama melalui setiap percakapan yang bermakna. 🌷
        </p>

        {{-- Navigasi Tombol --}}
        <div class="mt-8 flex flex-wrap justify-center gap-4 fadeUp">
            <a href="/" class="px-5 py-2 rounded-full bg-blue-200 text-blue-800 font-semibold hover:bg-blue-300 transition">Home</a>
            <a href="/about" class="px-5 py-2 rounded-full bg-blue-200 text-blue-800 font-semibold hover:bg-blue-300 transition">Tentang Saya</a>
            <a href="/skills" class="px-5 py-2 rounded-full bg-blue-200 text-blue-800 font-semibold hover:bg-blue-300 transition">Keahlian</a>
            <a href="/hobi" class="px-5 py-2 rounded-full bg-blue-200 text-blue-800 font-semibold hover:bg-blue-300 transition">Hobi Saya</a>
        </div>
    </div>

    <script>
        // Auto-hilangin data flash
        setTimeout(() => {
            const box = document.getElementById('flashData');
            if (box) box.remove();
        }, 5000);
    </script>
</x-layout>
