<x-app-layout>
    

    <div class="p-6 space-y-6">
        {{-- Welcome --}}
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-2xl font-bold text-gray-800">Selamat Datang, {{ auth()->user()->name }}!</h3>
            <p class="text-gray-600 mt-2">Kelola kegiatan, lihat laporan, dan pantau statistik kegiatan Anda.</p>
        </div>

        {{-- Menu Utama: Horizontal --}}
        <div class="flex flex-wrap gap-4 justify-start">
            {{-- Kelola Kegiatan --}}
            <a href="{{ route('kegiatan.index') }}" 
               class="flex-1 min-w-[180px] bg-blue-600 hover:bg-blue-700 text-black font-semibold px-4 py-4 rounded-lg shadow text-center transition duration-200">
                <svg class="w-8 h-8 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M9 17v-6h6v6m2 4H7a2 2 0 01-2-2V7a2 2 0 012-2h5l2 2h5a2 2 0 012 2v12a2 2 0 01-2 2z"/>
                </svg>
                Kelola Kegiatan
            </a>

            {{-- Laporan Kegiatan --}}
            <a href="{{ route('kegiatan.laporan') }}" 
               class="flex-1 min-w-[180px] bg-green-600 hover:bg-green-700 text-black font-semibold px-4 py-4 rounded-lg shadow text-center transition duration-200">
                <svg class="w-8 h-8 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M9 17v-6h6v6m2 4H7a2 2 0 01-2-2V7a2 2 0 012-2h5l2 2h5a2 2 0 012 2v12a2 2 0 01-2 2z"/>
                </svg>
                Laporan Kegiatan
            </a>

            {{-- Statistik Kegiatan --}}
            <a href="{{ route('kegiatan.statistik') }}" 
               class="flex-1 min-w-[180px] bg-purple-600 hover:bg-purple-700 text-black font-semibold px-4 py-4 rounded-lg shadow text-center transition duration-200">
                <svg class="w-8 h-8 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M11 11V3m0 8a4 4 0 104 4H7a4 4 0 104-4z"/>
                </svg>
                Statistik Kegiatan
            </a>
        </div>

        {{-- Ringkasan Singkat --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mt-6">
            <div class="bg-white p-4 rounded-lg shadow text-center">
                <h4 class="text-gray-600 font-medium">Total Kegiatan</h4>
                <p class="text-2xl font-bold text-gray-800">{{ $totalKegiatan ?? 0 }}</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow text-center">
                <h4 class="text-gray-600 font-medium">Kegiatan Bulan Ini</h4>
                <p class="text-2xl font-bold text-gray-800">{{ $kegiatanBulanIni ?? 0 }}</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow text-center">
                <h4 class="text-gray-600 font-medium">Kegiatan Terakhir</h4>
                <p class="text-2xl font-bold text-gray-800">{{ $kegiatanTerakhir ?? '-' }}</p>
            </div>
        </div>
    </div>
</x-app-layout>
