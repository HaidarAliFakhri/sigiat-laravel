<x-app-layout>
    <x-slot name="header">
    <div class="flex items-center justify-between">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Kegiatan
        </h2>

        <button onclick="window.history.back()"
                class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-3 py-1 rounded shadow text-sm transition duration-200">
            Kembali
        </button>
    </div>
</x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto bg-white p-6 shadow-lg rounded-lg">

            <form method="POST" action="{{ route('kegiatan.store') }}">
                @csrf

                {{-- Judul --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-1">Judul</label>
                    <input type="text" name="judul" 
                           class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                           placeholder="Masukkan judul kegiatan" required>
                </div>

                {{-- Tanggal --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-1">Tanggal</label>
                    <input type="date" name="tanggal" 
                           class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                           required>
                </div>

                {{-- Lokasi --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-1">Lokasi</label>
                    <input type="text" name="lokasi"
                           class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Masukkan lokasi kegiatan" required>
                </div>

                {{-- Deskripsi --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-1">Deskripsi</label>
                    <textarea name="deskripsi" 
                              class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                              placeholder="Deskripsi kegiatan (opsional)"></textarea>
                </div>

                {{-- Tombol --}}
                <div class="flex justify-end">
                    <button type="submit" 
                            class="bg-green-600 hover:bg-green-700 text-black font-semibold px-6 py-2 rounded-lg shadow transition duration-200">
                        Simpan
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
