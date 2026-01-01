<x-app-layout>
    <x-slot name="header">
    <div class="flex items-center justify-between">
        <h2 class="font-semibold text-xl text-gray-800">
            Statistik Kegiatan per Bulan
        </h2>

        <button onclick="window.history.back()"
                class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-3 py-1 rounded shadow text-sm transition duration-200">
            Kembali
        </button>
    </div>
</x-slot>

    <div class="p-6 space-y-6">
        {{-- Card --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Jumlah Kegiatan per Bulan</h3>

            {{-- Data dari Blade --}}
            <div id="chartData"
                 data-bulan='@json($bulan)'
                 data-total='@json($total)'
                 class="hidden"></div>

            {{-- Canvas Chart --}}
            <canvas id="chartKegiatan" class="w-full" style="max-height:400px;"></canvas>
        </div>
    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const dataEl = document.getElementById('chartData');
        const bulan = JSON.parse(dataEl.dataset.bulan);
        const total = JSON.parse(dataEl.dataset.total);

        const ctx = document.getElementById('chartKegiatan').getContext('2d');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: bulan,
                datasets: [{
                    label: 'Jumlah Kegiatan',
                    data: total,
                    backgroundColor: '#2563eb',
                    borderRadius: 6, // Membuat bar sedikit membulat
                    barThickness: 25, // Membuat bar lebih ramping
                    maxBarThickness: 30
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false, // biar tinggi bisa diatur
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            boxWidth: 20,
                            padding: 10
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y + ' kegiatan';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: '#374151',
                            font: { size: 14 }
                        },
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#374151',
                            font: { size: 14 },
                            precision: 0
                        },
                        grid: {
                            color: '#e5e7eb'
                        }
                    }
                }
            }
        });
    </script>
</x-app-layout>
