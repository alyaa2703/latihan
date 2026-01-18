<x-admin.layout>
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-3xl font-bold mb-6">📧 Pesan Kontak</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($kontaks->isEmpty())
            <div class="text-center py-12">
                <p class="text-gray-500 text-lg">Belum ada pesan kontak.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border px-4 py-2 text-left text-sm font-semibold text-gray-700">Nama</th>
                            <th class="border px-4 py-2 text-left text-sm font-semibold text-gray-700">Email</th>
                            <th class="border px-4 py-2 text-left text-sm font-semibold text-gray-700">Pesan</th>
                            <th class="border px-4 py-2 text-left text-sm font-semibold text-gray-700">Tanggal</th>
                            <th class="border px-4 py-2 text-center text-sm font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kontaks as $kontak)
                            <tr class="hover:bg-gray-50">
                                <td class="border px-4 py-3 text-sm font-medium text-gray-800">{{ $kontak->nama }}</td>
                                <td class="border px-4 py-3 text-sm text-blue-600 underline">
                                    <a href="mailto:{{ $kontak->email }}" target="_blank">{{ $kontak->email }}</a>
                                </td>
                                <td class="border px-4 py-3 text-sm text-gray-700 max-w-xs truncate" title="{{ $kontak->pesan }}">{{ Str::limit($kontak->pesan, 80) }}</td>
                                <td class="border px-4 py-3 text-xs text-gray-500">{{ $kontak->created_at->format('d M Y H:i') }}</td>
                                <td class="border px-4 py-3 text-center">
                                    <form method="POST" action="{{ route('admin.kontaks.destroy', $kontak->id) }}" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-semibold text-sm" onclick="return confirm('Hapus pesan ini?')">
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <p class="text-sm text-blue-700">Total pesan: <strong>{{ $kontaks->count() }}</strong></p>
            </div>
        @endif

        <div class="mt-6">
            <a href="/admin/dashboard" class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-2 rounded-lg font-semibold">
                ← Kembali ke Dashboard
            </a>
        </div>
    </div>
</x-admin.layout>
