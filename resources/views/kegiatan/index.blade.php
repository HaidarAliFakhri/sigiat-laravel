<x-app-layout>
    <x-slot name="header">
    <div class="flex items-center justify-between">
        <h2 class="font-semibold text-xl text-gray-800">
            Daftar Kegiatan
        </h2>

        <button onclick="window.history.back()"
                class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-3 py-1 rounded shadow text-sm transition duration-200">
            Kembali
        </button>
    </div>
</x-slot>


    <div class="p-6 space-y-6">

        {{-- Tombol Tambah --}}
        <div class="flex justify-end">
            <a href="{{ route('kegiatan.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-black font-semibold px-4 py-2 rounded shadow transition duration-200">
                + Tambah Kegiatan
            </a>
        </div>

        {{-- Table --}}
        <div class="w-full overflow-x-auto bg-white shadow rounded-lg">
            <table class="w-full min-w-max divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Judul</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Lokasi</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-700 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($kegiatans as $kegiatan)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">{{ $kegiatan->judul }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d M Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $kegiatan->lokasi }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex justify-center items-center space-x-2">
                                    <a href="{{ route('kegiatan.edit', $kegiatan->id) }}"
                                       class="bg-yellow-500 hover:bg-yellow-600 text-black px-3 py-1 rounded shadow transition duration-200">
                                        Edit
                                    </a>

                                    <form action="{{ route('kegiatan.destroy', $kegiatan->id) }}"
                                          method="POST"
                                          class="inline-block"
                                          onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded shadow transition duration-200">
                                            Hapus
                                        </button>
                                    </form>

                                    <span class="bg-gray-200 text-gray-700 px-2 py-1 rounded text-sm">
                                        {{ $kegiatan->status ?? 'Belum selesai' }}
                                    </span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                Belum ada kegiatan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-app-layout>
