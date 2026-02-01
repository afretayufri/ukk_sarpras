<x-layouts.app :title="__('Complaints')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">
        @include('partials.head')
        <x-alert />

        <!-- Header -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-500 via-blue-600 to-blue-700 p-8 shadow-2xl">
            <div class="absolute inset-0 bg-grid-white/[0.05] bg-[size:20px_20px]"></div>
            <div class="absolute -right-10 -top-10 size-40 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute -bottom-10 -left-10 size-40 rounded-full bg-white/10 blur-3xl"></div>

            <div class="relative flex items-center justify-between">
                <div class="flex items-center gap-3 mb-2">
                    <div class="rounded-xl bg-white/20 p-2.5 backdrop-blur-sm border border-white/30">
                        <svg class="size-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-white drop-shadow-lg">Complaints</h1>
                        <p class="text-blue-100">Daftar laporan yang pernah kamu kirim.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search & Action -->
        <div class="rounded-2xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 shadow-lg">
            <div class="p-6">
                <div class="flex flex-col lg:flex-row gap-4 items-start lg:items-center justify-between">
                    
                    <!-- Placeholder search, bisa dihubungkan nanti -->
                    <form action="{{ route('student.complaints.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 items-center flex-1 w-full lg:w-auto">
                        <div class="relative w-full sm:max-w-md">
                            <div class="absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none">
                                <svg class="size-5 text-neutral-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <path d="m21 21-4.3-4.3"></path>
                                </svg>
                            </div>
                            <input type="text" name="keywords" value="{{ $keywords ?? '' }}" placeholder="Cari kategori/ lokasi..."
                                   class="w-full rounded-xl border-2 border-neutral-200 dark:border-neutral-700
                                   bg-neutral-50 dark:bg-neutral-800 py-3 pl-12 pr-4 text-sm
                                   placeholder:text-neutral-400
                                   focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 focus:bg-white
                                   transition-all duration-200">
                        </div>

                        <div class="flex gap-2">
                            <button type="submit"
                                    class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 px-5 py-3 text-sm font-semibold text-white
                                    hover:from-blue-600 hover:to-blue-700 focus:ring-2 focus:ring-blue-500/40 active:scale-95 transition-all shadow-md hover:shadow-lg">
                                Cari
                            </button>
                            @if(!empty($keywords))
                                <a href="{{ route('student.complaints.index') }}"
                                   class="inline-flex items-center gap-2 rounded-xl border-2 border-neutral-300 dark:border-neutral-600 px-5 py-3 text-sm font-medium
                                   hover:bg-neutral-50 dark:hover:bg-neutral-800 active:scale-95 transition-all">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>

                    <!-- Action button -->
                    <a href="{{ route('student.complaints.create') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600
                       px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-500/50
                       hover:shadow-xl hover:shadow-blue-500/60 hover:from-blue-600 hover:to-blue-700 hover:scale-105 active:scale-95 transition-all">
                        + Buat Complaint
                    </a>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="rounded-2xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 overflow-hidden shadow-lg">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gradient-to-r from-blue-50 to-blue-100 dark:from-neutral-800 dark:to-neutral-900 border-b-2 border-blue-200 dark:border-neutral-700">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold text-blue-900 dark:text-neutral-300 w-20">No</th>
                            <th class="px-6 py-4 text-left font-semibold text-blue-900 dark:text-neutral-300">Kategori</th>
                            <th class="px-6 py-4 text-left font-semibold text-blue-900 dark:text-neutral-300">Lokasi</th>
                            <th class="px-6 py-4 text-center font-semibold text-blue-900 dark:text-neutral-300">Status</th>
                            <th class="px-6 py-4 text-center font-semibold text-blue-900 dark:text-neutral-300">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-neutral-200 dark:divide-neutral-800">
                        @forelse($complaint as $item)
                            <tr class="hover:bg-[#bfdbfe]/30 dark:hover:bg-blue-900/10 transition-all duration-200 group">
                                <td class="px-6 py-4 text-center font-semibold">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4">{{ $item->category?->name ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $item->location }}</td>
                                <td class="px-6 py-4 text-center">
                                    @php $status = $item->aspiration?->status; @endphp
                                    @if ($status === 1)
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">Pending</span>
                                    @elseif ($status === 2)
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">In Progress</span>
                                    @elseif ($status === 3)
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Done</span>
                                    @else
                                        <span class="text-neutral-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('student.complaints.show', $item) }}"
                                           class="px-3 py-2 rounded-lg bg-[#bfdbfe] dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 font-medium">Detail</a>

                                        @if ($status === 1)
                                            <a href="{{ route('student.complaints.edit', $item) }}"
                                               class="px-3 py-2 rounded-lg bg-blue-100 text-blue-700 font-medium">Edit</a>
                                            <form action="{{ route('student.complaints.destroy', $item) }}" method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus complaint ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-2 rounded-lg bg-red-100 text-red-700 font-medium">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center text-center">
                                        <h3 class="text-lg font-semibold text-neutral-700 dark:text-neutral-300 mb-1">Belum ada complaint</h3>
                                        <p class="text-neutral-500 dark:text-neutral-400 mb-4">Mulai dengan mengirim complaint pertama kamu.</p>
                                        <a href="{{ route('student.complaints.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-blue-500 to-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:from-blue-600 hover:to-blue-700 transition-all shadow-md hover:shadow-lg">
                                            + Buat Complaint
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
