<x-layouts.app :title="__('Dashboard Admin')">

    <div class="flex flex-col gap-6">

        {{-- Header --}}
        <div class="p-4">
            <h1 class="text-2xl font-bold text-gray-900">
                Selamat Datang Admin 👋🏻
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Waktunya mengelola sekolah dengan efisien dan penuh semangat!
            </p>
        </div>

        {{-- Card Statistik --}}
        <div class="grid grid-cols-1 gap-4 md:grid-cols-4">

            {{-- pending --}}
            <div class="group cursor-pointer rounded-xl h-40 bg-white p-5 shadow transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-xl border-l-4 border-yellow-400 flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm text-neutral-500">Pending</p>
                        <p class="mt-2 text-4xl font-bold text-yellow-500">{{ $pendingAspirations }}</p>
                    </div>
                    <div class="p-3 rounded-xl bg-yellow-100 text-yellow-600">
                        <svg class="size-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <span class="text-xs text-yellow-600 opacity-0 group-hover:opacity-100 transition">pending</span>
            </div>

            {{-- diproses --}}
            <div class="group cursor-pointer rounded-xl h-40 bg-white p-5 shadow transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-xl border-l-4 border-blue-500 flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm text-neutral-500">Diproses</p>
                        <p class="mt-2 text-4xl font-bold text-blue-600">{{ $inProgressAspirations }}</p>
                    </div>
                    <div class="p-3 rounded-xl bg-blue-100 text-blue-600">
                        <svg class="size-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582M20 20v-5h-.581M5 9a7 7 0 0114 0 7 7 0 01-14 0z" />
                        </svg>
                    </div>
                </div>
                <span class="text-xs text-blue-600 opacity-0 group-hover:opacity-100 transition">Sedang diproses</span>
            </div>

            {{-- selesai --}}
            <div class="group cursor-pointer rounded-xl h-40 bg-white p-5 shadow transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-xl border-l-4 border-emerald-500 flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm text-neutral-500">Selesai</p>
                        <p class="mt-2 text-4xl font-bold text-emerald-600">{{ $doneAspirations }}</p>
                    </div>
                    <div class="p-3 rounded-xl bg-emerald-100 text-emerald-600">
                        <svg class="size-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                </div>
                <span class="text-xs text-emerald-600 opacity-0 group-hover:opacity-100 transition">Sudah selesai</span>
            </div>

            {{-- total --}}
            <div class="group cursor-pointer rounded-xl h-40 bg-white p-5 shadow transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-xl border-l-4 border-purple-500 flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm text-neutral-500">Total Pengaduan</p>
                        <p class="mt-2 text-4xl font-bold text-purple-600">{{ $totalAspirations }}</p>
                    </div>
                    <div class="p-3 rounded-xl bg-purple-100 text-purple-600">
                        <svg class="size-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 3v18m4-14v14m4-10v10" />
                        </svg>
                    </div>
                </div>
                <span class="text-xs text-purple-600 opacity-0 group-hover:opacity-100 transition">Semua data</span>
            </div>

        </div>

        {{-- LINE CHART --}}
        <div class="rounded-2xl bg-white p-6 shadow h-[540px] transition-all duration-300 hover:shadow-xl">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-gray-700">Grafik Aspirasi Per Bulan</h2>
                <span class="text-xs text-gray-400">{{ now()->year }}</span>
            </div>
            <div style="height: 440px;">
                <canvas id="lineChart"></canvas>
            </div>
        </div>

    </div>

    {{-- PENTING: Script Chart.js dan render di sini langsung (bukan di @push) --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        (function() {
            // Data dari controller
            const chartData = {
                pending: @json(array_values($chartDataPending)),
                proses: @json(array_values($chartDataProses)),
                selesai: @json(array_values($chartDataSelesai)),
                total: @json(array_values($chartDataTotal))
            };

            function initChart() {
                const canvas = document.getElementById('lineChart');
                if (!canvas) {
                    console.warn('Canvas #lineChart tidak ditemukan, retry...');
                    setTimeout(initChart, 50);
                    return;
                }

                if (typeof Chart === 'undefined') {
                    console.warn('Chart.js belum load, retry...');
                    setTimeout(initChart, 50);
                    return;
                }

                // Destroy chart lama jika ada
                if (window.adminLineChart) {
                    window.adminLineChart.destroy();
                }

                const ctx = canvas.getContext('2d');
                window.adminLineChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                        datasets: [
                            {
                                label: 'Pending',
                                data: chartData.pending,
                                borderColor: '#facc15',
                                backgroundColor: 'rgba(250,204,21,0.08)',
                                tension: 0.4,
                                fill: true,
                                borderWidth: 2,
                                pointRadius: 3,
                                pointHoverRadius: 8,
                                pointBackgroundColor: '#facc15',
                                pointBorderWidth: 2,
                                pointBorderColor: '#fff',
                                pointHoverBorderWidth: 3
                            },
                            {
                                label: 'Proses',
                                data: chartData.proses,
                                borderColor: '#3b82f6',
                                backgroundColor: 'rgba(59,130,246,0.15)',
                                tension: 0.4,
                                fill: true,
                                borderWidth: 3,
                                pointRadius: 3,
                                pointHoverRadius: 8,
                                pointBackgroundColor: '#3b82f6',
                                pointBorderWidth: 2,
                                pointBorderColor: '#fff',
                                pointHoverBorderWidth: 3
                            },
                            {
                                label: 'Selesai',
                                data: chartData.selesai,
                                borderColor: '#10b981',
                                backgroundColor: 'rgba(16,185,129,0.08)',
                                tension: 0.4,
                                fill: true,
                                borderWidth: 2,
                                pointRadius: 3,
                                pointHoverRadius: 8,
                                pointBackgroundColor: '#10b981',
                                pointBorderWidth: 2,
                                pointBorderColor: '#fff',
                                pointHoverBorderWidth: 3
                            },
                            {
                                label: 'Total',
                                data: chartData.total,
                                borderColor: '#7c3aed',
                                borderWidth: 2,
                                borderDash: [5, 5],
                                fill: false,
                                tension: 0.4,
                                pointRadius: 3,
                                pointHoverRadius: 8,
                                pointBackgroundColor: '#7c3aed',
                                pointBorderWidth: 2,
                                pointBorderColor: '#fff',
                                pointHoverBorderWidth: 3
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { 
                            intersect: true,
                            mode: 'point'
                        },
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top',
                                align: 'end',
                                labels: {
                                    usePointStyle: true,
                                    pointStyle: 'circle',
                                    padding: 20,
                                    font: { size: 12, weight: '500' }
                                }
                            },
                            tooltip: {
                                enabled: true,
                                position: 'nearest',
                                backgroundColor: '#ffffff',
                                titleColor: '#1f2937',
                                bodyColor: '#6b7280',
                                borderColor: '#e5e7eb',
                                borderWidth: 1,
                                padding: 12,
                                cornerRadius: 8,
                                displayColors: true,
                                boxPadding: 6,
                                caretSize: 6,
                                caretPadding: 10,
                                callbacks: {
                                    label: function(context) {
                                        let label = context.dataset.label || '';
                                        if (label) {
                                            label += ': ';
                                        }
                                        if (context.parsed.y !== null) {
                                            label += context.parsed.y;
                                        }
                                        return label;
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false, drawBorder: false },
                                ticks: { 
                                    color: '#9ca3af', 
                                    font: { size: 11 }
                                }
                            },
                            y: {
                                display: true,
                                beginAtZero: true,
                                grid: { 
                                    color: 'rgba(229, 231, 235, 0.5)', 
                                    drawBorder: false 
                                },
                                ticks: {
                                    display: true,
                                    stepSize: 1,
                                    precision: 0,
                                    padding: 10,
                                    color: '#6b7280',
                                    font: { 
                                        size: 12,
                                        weight: '500'
                                    },
                                    callback: function(value) {
                                        return value;
                                    }
                                },
                                border: { display: false }
                            }
                        }
                    }
                });

                console.log('✅ Chart berhasil dirender!');
            }

            // Jalankan saat script ini diload
            initChart();

            // Event listener untuk Livewire
            document.addEventListener('livewire:navigated', function() {
                console.log('🔄 Livewire navigation detected');
                setTimeout(initChart, 100);
            });
        })();
    </script>

</x-layouts.app>