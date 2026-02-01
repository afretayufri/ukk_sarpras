<x-layouts.app :title="__('Daftar Aspirasi')">

<div class="flex h-full w-full flex-1 flex-col gap-8">
    @include('partials.head')
    <x-alert />

    {{-- HEADER --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-500 via-blue-600 to-blue-700 p-8 shadow-2xl">
        <div class="absolute inset-0 bg-grid-white/[0.05] bg-[size:20px_20px]"></div>
        <div class="relative">
            <div class="flex items-center gap-3 mb-2">
                <div class="rounded-xl bg-white/20 p-2.5 backdrop-blur-sm border border-white/30">
                    <svg class="size-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-white drop-shadow-lg">Daftar Aspirasi</h1>
            </div>
            <p class="text-blue-100 ml-14">Pantau dan tanggapi pengaduan dari seluruh siswa.</p>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="rounded-2xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 overflow-hidden shadow-lg">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gradient-to-r from-blue-50 to-blue-100 dark:from-neutral-800 dark:to-neutral-900 border-b-2 border-blue-200 dark:border-neutral-700">
                    <tr>
                        <th class="px-6 py-4 text-center font-semibold text-blue-900 dark:text-neutral-300 w-16">No</th>
                        <th class="px-6 py-4 text-left font-semibold text-blue-900 dark:text-neutral-300">Siswa</th>
                        <th class="px-6 py-4 text-left font-semibold text-blue-900 dark:text-neutral-300">Kategori</th>
                        <th class="px-6 py-4 text-left font-semibold text-blue-900 dark:text-neutral-300">Lokasi</th>
                        <th class="px-6 py-4 text-center font-semibold text-blue-900 dark:text-neutral-300">Status</th>
                        <th class="px-6 py-4 text-center font-semibold text-blue-900 dark:text-neutral-300">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-neutral-200 dark:divide-neutral-800">
                    @forelse($aspirations as $item)
                        <tr class="hover:bg-[#bfdbfe]/30 dark:hover:bg-blue-900/10 transition-all duration-200">
                            <td class="px-6 py-4 text-center font-semibold">{{ $loop->iteration + ($aspirations->firstItem() - 1) }}</td>

                            {{-- SISWA --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center font-bold text-xs text-blue-700">
                                        {{ substr($item->complaint?->student?->user?->name ?? '-', 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-800 dark:text-gray-200">{{ $item->complaint?->student?->user?->name ?? '-' }}</div>
                                        <div class="text-[11px] text-neutral-500 dark:text-neutral-400 uppercase">NISN: {{ $item->complaint?->student?->nisn ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>

                            {{-- KATEGORI --}}
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 text-[10px] font-bold uppercase rounded-full bg-blue-50 text-blue-700">
                                    {{ $item->complaint?->category?->name ?? '-' }}
                                </span>
                            </td>

                            {{-- LOKASI --}}
                            <td class="px-6 py-4">{{ $item->complaint?->location ?? '-' }}</td>

                            {{-- STATUS --}}
                            <td class="px-6 py-4 text-center">
                                @php
                                    $statusNames = [1 => 'Pending', 2 => 'Diproses', 3 => 'Selesai'];
                                    $statusColors = [1 => 'bg-yellow-100 text-yellow-700', 2 => 'bg-indigo-100 text-indigo-700', 3 => 'bg-green-100 text-green-700'];
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$item->status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ $statusNames[$item->status] ?? '-' }}
                                </span>
                            </td>

                            {{-- AKSI --}}
                           <td class="px-6 py-4 text-center">
    <div class="flex justify-center gap-2">
        <!-- Detail Icon: Mata -->
        <a href="{{ route('admin.aspirations.show', $item) }}"
           class="w-10 h-10 flex items-center justify-center rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200 transition-all duration-200"
           title="Detail Aspirasi">
            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
        </a>

        <!-- Tanggapi Icon: Pensil + Kertas -->
        <a href="{{ route('admin.aspirations.edit', $item) }}"
           class="w-10 h-10 flex items-center justify-center rounded-lg bg-blue-600 hover:bg-blue-700 text-white transition-all duration-200"
           title="Tanggapi Aspirasi">
            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 20h9" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M16.5 3.5a2.121 2.121 0 113 3L7 19H4v-3L16.5 3.5z" />
            </svg>
        </a>
    </div>
</td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-blue-700">
                                😄 Belum ada aspirasi yang masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-6">
            {{ $aspirations->links() }}
        </div>
    </div>
</div>

</x-layouts.app>
