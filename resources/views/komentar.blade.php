<x-layout>
    <x-slot:title>{{$title}}</x-slot:title>

    <div class="p-6">
        <h1 class="text-3xl font-bold mb-4">Halaman Komentar</h1>

        <form action="/komentar/kirim" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold mb-2">Nama:</label>
                <input type="text" name="nama" placeholder="Masukkan nama kamu" 
                       class="w-full border rounded-lg px-3 py-2 text-gray-800" required>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Email:</label>
                <input type="email" name="email" placeholder="Masukkan email kamu"
                       class="w-full border rounded-lg px-3 py-2 text-gray-800" required>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Komentar:</label>
                <textarea name="pesan" rows="4" placeholder="Tulis komentar kamu di sini..."
                          class="w-full border rounded-lg px-3 py-2 text-gray-800" required></textarea>
            </div>

            <button type="submit" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold">
                Kirim Komentar
            </button>
        </form>

        <div class="mt-10">
            <h2 class="text-2xl font-bold mb-4">Komentar Terbaru</h2>
            <p class="text-gray-400">Belum ada komentar. Jadilah yang pertama!</p>
        </div>
    </div>
</x-layout>
