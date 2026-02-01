<x-layouts.app :title="__('Classrooms')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">
        @include('partials.head')
        <x-alert />

        <!-- Header -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-500 via-blue-600 to-blue-700 p-8 shadow-2xl">
            <div class="absolute inset-0 bg-grid-white/[0.05] bg-[size:20px_20px]"></div>
            <div class="absolute -right-10 -top-10 size-40 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute -bottom-10 -left-10 size-40 rounded-full bg-white/10 blur-3xl"></div>

            <div class="relative flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <div class="rounded-xl bg-white/20 p-2.5 backdrop-blur-sm border border-white/30">
                            <svg class="size-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold text-white drop-shadow-lg">Manajemen Kelas</h1>
                            <p class="text-blue-100">Kelola Data Kelas Sekolah</p>
                        </div>
                    </div>
                </div>

                <!-- Stats Badge (DIHAPUS) -->
            </div>
        </div>

        <!-- Search & Action -->
        <div class="rounded-2xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 shadow-lg">
            <div class="p-6">
                <div class="flex flex-col lg:flex-row gap-4 items-start lg:items-center justify-between">

                    <form action="{{ route('admin.classrooms.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 items-center flex-1 w-full lg:w-auto">
                        <div class="relative w-full sm:max-w-md">
                            <div class="absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none">
                                <svg class="size-5 text-neutral-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <path d="m21 21-4.3-4.3"></path>
                                </svg>
                            </div>

                            <input type="text"
                                   name="keywords"
                                   value="{{ $keywords ?? '' }}"
                                   placeholder="Cari nama kelas..."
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
                                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <path d="m21 21-4.3-4.3"></path>
                                </svg>
                                Cari
                            </button>

                            @if (!empty($keywords))
                                <a href="{{ route('admin.classrooms.index') }}"
                                   class="inline-flex items-center gap-2 rounded-xl border-2 border-neutral-300 dark:border-neutral-600 px-5 py-3 text-sm font-medium
                                   hover:bg-neutral-50 dark:hover:bg-neutral-800 active:scale-95 transition-all">
                                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>

                    <a href="{{ route('admin.classrooms.create') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600
                       px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-500/50
                       hover:shadow-xl hover:shadow-blue-500/60 hover:from-blue-600 hover:to-blue-700 hover:scale-105 active:scale-95 transition-all">
                        <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Kelas
                    </a>
                </div>

                <!-- Filter Info -->
                @if (!empty($keywords))
                    <div class="mt-4 rounded-xl bg-[#bfdbfe] dark:bg-blue-900/20 border-2 border-blue-300 dark:border-blue-800 px-4 py-3">
                        <div class="flex items-center gap-2 text-sm">
                            <svg class="size-4 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-blue-800 dark:text-blue-300">
                                Menampilkan hasil pencarian untuk: <strong>"{{ $keywords }}"</strong>
                            </span>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Table -->
        <div class="rounded-2xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 overflow-hidden shadow-lg">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gradient-to-r from-blue-50 to-blue-100 dark:from-neutral-800 dark:to-neutral-900 border-b-2 border-blue-200 dark:border-neutral-700">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold text-blue-900 dark:text-neutral-300 w-20">
                                <div class="flex items-center gap-2">
                                    <span>No</span>
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-blue-900 dark:text-neutral-300">
                                <span>Nama Kelas</span>
                            </th>
                            <th class="px-6 py-4 text-center font-semibold text-blue-900 dark:text-neutral-300 w-48">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-neutral-200 dark:divide-neutral-800">
                        @forelse($data as $classroom)
                            <tr class="hover:bg-[#bfdbfe]/30 dark:hover:bg-blue-900/10 transition-all duration-200 group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-[#bfdbfe] dark:bg-blue-900/30 font-bold text-blue-700 dark:text-blue-300 group-hover:bg-blue-300 dark:group-hover:bg-blue-800/50 transition-all shadow-sm">
                                        {{ $loop->iteration + ($data->firstItem() - 1) }}
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <p class="font-semibold text-neutral-900 dark:text-white">{{ $classroom->class_name }}</p>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.classrooms.edit', $classroom) }}"
                                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#bfdbfe] dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 font-medium border border-blue-300 dark:border-blue-800
                                           hover:bg-blue-300 dark:hover:bg-blue-900/50 active:scale-95 transition-all group/btn shadow-sm hover:shadow-md">
                                            <svg class="size-4 group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>

                                        <form action="{{ route('admin.classrooms.destroy', $classroom) }}" method="POST"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas {{ $classroom->class_name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 font-medium border border-red-300 dark:border-red-800
                                                    hover:bg-red-200 dark:hover:bg-red-900/50 active:scale-95 transition-all group/btn shadow-sm hover:shadow-md">
                                                <svg class="size-4 group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-16">
                                    <div class="flex flex-col items-center justify-center text-center">
                                        <div class="rounded-full bg-[#bfdbfe] dark:bg-blue-900/30 p-6 mb-4 border-2 border-blue-300 dark:border-blue-800">
                                            <svg class="size-12 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                            </svg>
                                        </div>
                                        <h3 class="text-lg font-semibold text-neutral-700 dark:text-neutral-300 mb-1">Belum Ada Data</h3>
                                        <p class="text-neutral-500 dark:text-neutral-400 mb-4">Data kelas belum tersedia. Mulai tambahkan kelas baru.</p>
                                        <a href="{{ route('admin.classrooms.create') }}"
                                           class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-blue-500 to-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:from-blue-600 hover:to-blue-700 transition-all shadow-md hover:shadow-lg">
                                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                            </svg>
                                            Tambah Kelas
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($data->hasPages())
                <div class="border-t-2 border-blue-200 dark:border-neutral-700 bg-gradient-to-r from-blue-50 to-blue-100 dark:from-neutral-800/50 dark:to-neutral-900/50 px-6 py-4">
                    {{ $data->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>