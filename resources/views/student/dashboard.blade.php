<x-layouts.app title="Dashboard Student">
    <div id="dashboardContainer" class="flex flex-col gap-8">

        {{-- HEADER --}}
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-500 via-blue-600 to-blue-700 p-8 shadow-2xl">
            <div class="absolute inset-0 bg-grid-white/[0.05] bg-[size:20px_20px]"></div>
            <div class="relative">
                <h1 class="text-3xl font-bold text-white drop-shadow">Dashboard Student</h1>
                <p class="mt-2 text-blue-100">
                    Halo, {{ auth()->user()->name }} 👋
                    <span class="ml-1">Pantau status complaint kamu di sini</span>
                </p>
            </div>
        </div>

        {{-- STATISTIC CARDS --}}
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $cards = [
                    ['title'=>'Total Complaint','count'=>$totalAspirations ?? 0,'color'=>'blue','icon'=>'🧾'],
                    ['title'=>'Pending','count'=>$pendingAspirations ?? 0,'color'=>'yellow','icon'=>'⏳'],
                    ['title'=>'Diproses','count'=>$inProgressAspirations ?? 0,'color'=>'indigo','icon'=>'🔧'],
                    ['title'=>'Selesai','count'=>$doneAspirations ?? 0,'color'=>'green','icon'=>'✅'],
                ];
            @endphp

            @foreach($cards as $card)
                <div class="rounded-2xl bg-white p-6 shadow-lg border border-{{ $card['color'] }}-200 
                            transition-all duration-300 ease-in-out
                            hover:scale-105 hover:shadow-2xl hover:-translate-y-1
                            hover:border-{{ $card['color'] }}-400
                            cursor-pointer group">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-{{ $card['color'] }}-700 
                                  group-hover:text-{{ $card['color'] }}-800 transition-colors">
                            {{ $card['title'] }}
                        </p>
                        <span class="text-{{ $card['color'] }}-500 text-xl 
                                     group-hover:scale-125 transition-transform duration-300">
                            {{ $card['icon'] }}
                        </span>
                    </div>
                    <h2 class="mt-2 text-3xl font-bold text-{{ $card['color'] }}-600
                               group-hover:text-{{ $card['color'] }}-700 transition-colors">
                        {{ $card['count'] }}
                    </h2>
                </div>
            @endforeach
        </div>

        {{-- CHART --}}
        <div class="rounded-2xl bg-white p-6 shadow-lg border border-blue-100">
            <h3 class="mb-4 text-lg font-semibold text-blue-800">Statistik Complaint Bulanan</h3>
            <div class="relative w-full" style="height: 400px;">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>

        {{-- COMPLAINT TERAKHIR --}}
        <div class="grid grid-cols-1 gap-6">
            <div class="col-span-1 lg:col-span-3 rounded-2xl bg-white p-6 shadow-lg border border-blue-100">
                <h3 class="mb-4 text-lg font-semibold text-blue-800">Complaint Terakhir</h3>
                <div class="space-y-4">
                    @forelse ($latestAspirations as $item)
                        <div class="flex items-center justify-between rounded-xl bg-[#bfdbfe]/40 p-4 border-l-4 border-blue-500">
                            <div>
                                <p class="font-medium text-gray-800">{{ \Illuminate\Support\Str::limit($item->complaint->description ?? 'Tanpa Deskripsi', 50) }}</p>
                                <p class="text-sm text-blue-700">Kategori: {{ $item->complaint->category->name ?? '-' }}</p>
                                <p class="text-sm text-gray-500">{{ $item->created_at->translatedFormat('d F Y') }}</p>
                            </div>
                            <span @class([
                                'rounded-full px-3 py-1 text-xs font-semibold',
                                'bg-yellow-100 text-yellow-700' => $item->status === 1,
                                'bg-indigo-100 text-indigo-700' => $item->status === 2,
                                'bg-green-100 text-green-700' => $item->status === 3,
                            ])>
                                @switch($item->status)
                                    @case(1) Pending @break
                                    @case(2) Diproses @break
                                    @case(3) Selesai @break
                                    @default - @endswitch
                            </span>
                        </div>
                    @empty
                        <div class="py-10 text-center text-blue-700">
                            😄 Belum ada complaint <br> Yuk laporkan fasilitas sekolah yang bermasalah!
                        </div>
                    @endforelse
                </div>

                {{-- BUTTON --}}
                <div class="flex items-start mt-4">
                    <a href="{{ route('student.complaints.index') }}"
                        class="w-full inline-flex items-center justify-center gap-2 rounded-xl
                               bg-gradient-to-r from-blue-500 to-blue-600
                               py-3 text-white font-semibold shadow-lg shadow-blue-500/40
                               hover:from-blue-600 hover:to-blue-700 hover:scale-[1.02]
                               active:scale-95 transition-all">
                        ➕ Ajukan Complaint Baru
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- SCRIPT CHART --}}
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
      function initDashboardChart() {
    const ctx = document.getElementById('monthlyChart');
    if (!ctx) return;

    const pending = @json($pending ?? Array(12).fill(0));
    const process = @json($inProgress ?? Array(12).fill(0));
    const done = @json($done ?? Array(12).fill(0));
    const total = @json($totalComplaints ?? Array(12).fill(0));

    if (window.monthlyChartInstance) window.monthlyChartInstance.destroy();

    window.monthlyChartInstance = new Chart(ctx.getContext('2d'), {
        type: 'bar',
        data: {
            labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
            datasets: [
                { label: 'Pending', data: pending, backgroundColor: 'rgba(250, 204, 21, 0.8)', barThickness: 18, borderRadius: 5 },
                { label: 'Diproses', data: process, backgroundColor: 'rgba(99, 102, 241, 0.8)', barThickness: 18, borderRadius: 5 },
                { label: 'Selesai', data: done, backgroundColor: 'rgba(34, 197, 94, 0.8)', barThickness: 18, borderRadius: 5 },
                { label: 'Total', data: total, backgroundColor: 'rgba(147, 51, 234, 0.8)', barThickness: 18, borderRadius: 5 },
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
        }
    });
}

// **PENTING**: panggil setiap kali dashboard muncul
function setupDashboardChart() {
    initDashboardChart();
}

// Kalau pakai Livewire atau SPA navigation
if (window.Livewire) {
    Livewire.hook('message.processed', () => {
        if(document.getElementById('dashboardContainer')) {
            setupDashboardChart();
        }
    });
}

// Kalau tidak pakai Livewire, panggil sekali di load awal
setupDashboardChart();

    </script>
    @endpush
</x-layouts.app>
