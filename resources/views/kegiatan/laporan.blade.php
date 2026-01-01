<x-app-layout>
    <x-slot name="header">
    <div class="flex items-center justify-between">
        <h2 class="font-semibold text-xl text-gray-800">
            Laporan Kegiatan
        </h2>

        <button onclick="window.history.back()"
                class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-3 py-1 rounded shadow text-sm transition duration-200">
            Kembali
        </button>
    </div>
</x-slot>

    <div class="p-6">

        <!-- Form Filter -->
        <form method="GET" class="mb-4 flex gap-4">
            <div>
                <label>Dari Tanggal</label>
                <input type="date" name="tanggal_mulai"
                       value="{{ request('tanggal_mulai') }}"
                       class="border rounded px-2 py-1">
            </div>

            <div>
                <label>Sampai Tanggal</label>
                <input type="date" name="tanggal_selesai"
                       value="{{ request('tanggal_selesai') }}"
                       class="border rounded px-2 py-1">
            </div>

            <div class="flex items-end">
                <button class="bg-blue-600 text-black px-4 py-2 rounded">
                    Filter
                </button>
            </div>
        </form>

        <!-- Tabel Laporan -->
        <table class="w-full border">
            <thead class="bg-gray-200">
                <tr>
                    <th class="border p-2">Judul</th>
                    <th class="border p-2">Tanggal</th>
                    <th class="border p-2">Lokasi</th>
                    <th class="border p-2">Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kegiatans as $kegiatan)
                    <tr>
                        <td class="border p-2">{{ $kegiatan->judul }}</td>
                        <td class="border p-2">{{ $kegiatan->tanggal }}</td>
                        <td class="border p-2">{{ $kegiatan->lokasi }}</td>
                        <td class="border p-2">{{ $kegiatan->deskripsi }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center p-4">
                            Tidak ada data
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
    <a href="{{ route('kegiatan.laporan.pdf', request()->query()) }}"
   class="inline-block bg-red-600 text-black px-4 py-2 rounded mb-4">
    Export PDF
</a>

</x-app-layout>
