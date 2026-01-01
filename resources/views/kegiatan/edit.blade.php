<x-app-layout>
    <x-slot name="header">
    <div class="flex items-center justify-between">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Kegiatan
        </h2>

        <button onclick="window.history.back()"
                class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-3 py-1 rounded shadow text-sm transition duration-200">
            Kembali
        </button>
    </div>
</x-slot>

    <div class="p-6 max-w-xl mx-auto">
        <form action="{{ route('kegiatan.update', $kegiatan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block font-semibold">Judul</label>
                <input type="text" name="judul"
                       value="{{ $kegiatan->judul }}"
                       class="w-full border px-3 py-2 rounded"
                       required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold">Tanggal</label>
                <input type="date" name="tanggal"
                       value="{{ $kegiatan->tanggal }}"
                       class="w-full border px-3 py-2 rounded"
                       required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold">Lokasi</label>
                <input type="text" name="lokasi"
                       value="{{ $kegiatan->lokasi }}"
                       class="w-full border px-3 py-2 rounded"
                       required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold">Deskripsi</label>
                <textarea name="deskripsi"
                          class="w-full border px-3 py-2 rounded">{{ $kegiatan->deskripsi }}</textarea>
            </div>

            <button class="bg-blue-600 text-black px-4 py-2 rounded">
                Update
            </button>
        </form>
    </div>
</x-app-layout>
