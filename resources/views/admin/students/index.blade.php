<x-layouts.app :title="__('Students')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">
        @include('partials.head')
        <x-alert />

        <!-- Header -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-500 via-blue-600 to-blue-700 p-8 shadow-2xl">
            <div class="absolute inset-0 bg-grid-white/[0.05] bg-[size:20px_20px]"></div>
            <div class="absolute -right-10 -top-10 size-40 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute -bottom-10 -left-10 size-40 rounded-full bg-white/10 blur-3xl"></div>

            <div class="relative">
                <div class="flex items-center gap-3 mb-2">
                    <div class="rounded-xl bg-white/20 p-2.5 backdrop-blur-sm border border-white/30">
                        <svg class="size-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 20h5v-2a3 3 0 00-5.356-1.857M9 20H4v-2a3 3 0 015.356-1.857M12 12a4 4 0 100-8 4 4 0 000 8z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-white drop-shadow-lg">Students</h1>
                        <p class="text-blue-100">Kelola data siswa</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search & Action -->
        <div class="rounded-2xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 p-6 shadow-lg">
            <div class="flex flex-col lg:flex-row gap-4 items-start lg:items-center justify-between">

                <!-- Search -->
                <form action="{{ route('admin.students.index') }}" method="GET"
                      class="flex flex-col sm:flex-row gap-3 items-center flex-1 w-full lg:w-auto">
                    <div class="relative w-full sm:max-w-md">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 size-5 text-neutral-400"
                             xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.3-4.3"></path>
                        </svg>

                        <input type="text" name="keywords" value="{{ $keywords ?? '' }}"
                               placeholder="Cari siswa / NISN / kelas..."
                               class="w-full rounded-xl border-2 border-neutral-200 dark:border-neutral-700
                               bg-neutral-50 dark:bg-neutral-800 py-3 pl-12 pr-4 text-sm placeholder:text-neutral-400
                               focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 focus:bg-white
                               transition-all duration-200">
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 px-5 py-3 text-sm font-semibold text-white hover:from-blue-600 hover:to-blue-700 focus:ring-2 focus:ring-blue-500/40 active:scale-95 transition-all shadow-md hover:shadow-lg">
                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21-4.3-4.3"></path>
                            </svg>
                            Cari
                        </button>

                        @if (!empty($keywords))
                            <a href="{{ route('admin.students.index') }}"
                               class="inline-flex items-center gap-2 rounded-xl border-2 border-neutral-300 dark:border-neutral-600 px-5 py-3 text-sm font-medium hover:bg-neutral-50 dark:hover:bg-neutral-800 active:scale-95 transition-all">
                                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Reset
                            </a>
                        @endif
                    </div>
                </form>

                <!-- Add Student -->
                <a href="{{ route('admin.students.create') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600
                   px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-500/50
                   hover:shadow-xl hover:shadow-blue-500/60 hover:from-blue-600 hover:to-blue-700 hover:scale-105 active:scale-95
                   transition-all duration-200">
                    <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Add Student
                </a>
            </div>
        </div>

        <!-- Table -->
        <div class="rounded-2xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 overflow-hidden shadow-lg">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gradient-to-r from-blue-50 to-blue-100 dark:from-neutral-800 dark:to-neutral-900 border-b-2 border-blue-200 dark:border-neutral-700">
                        <tr>
                            <th class="px-6 py-4 text-center font-semibold text-blue-900 dark:text-neutral-300 w-16">No</th>
                            <th class="px-6 py-4 text-left font-semibold text-blue-900 dark:text-neutral-300">Nama</th>
                            <th class="px-6 py-4 text-left font-semibold text-blue-900 dark:text-neutral-300">Email</th>
                            <th class="px-6 py-4 text-center font-semibold text-blue-900 dark:text-neutral-300">NISN</th>
                            <th class="px-6 py-4 text-left font-semibold text-blue-900 dark:text-neutral-300">Kelas</th>
                            <th class="px-6 py-4 text-center font-semibold text-blue-900 dark:text-neutral-300">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-neutral-200 dark:divide-neutral-800">
                        @forelse($students as $student)
                            <tr class="hover:bg-[#bfdbfe]/30 dark:hover:bg-blue-900/10 transition-all duration-200 group">
                                <td class="px-6 py-4 text-center">
                                    <div class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-[#bfdbfe] dark:bg-blue-900/30 font-bold text-blue-700 dark:text-blue-300 group-hover:bg-blue-300 dark:group-hover:bg-blue-800/50 transition-all shadow-sm">
                                        {{ $loop->iteration + ($students->firstItem() - 1) }}
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <p class="font-semibold text-neutral-900 dark:text-white">{{ $student->user->name }}</p>
                                </td>

                                <td class="px-6 py-4">
                                    <p class="text-neutral-600 dark:text-neutral-400">{{ $student->user->email }}</p>
                                </td>

                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center px-3 py-1 rounded-lg bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 font-medium text-xs">
                                        {{ $student->nisn }}
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    <p class="font-medium text-neutral-700 dark:text-neutral-300">{{ $student->classroom->class_name ?? '-' }}</p>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-2">
                                        <!-- Edit Icon -->
                                        <a href="{{ route('admin.students.edit', $student) }}"
                                           class="inline-flex items-center justify-center w-10 h-10 rounded-lg
                                                  bg-[#bfdbfe] dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 border border-blue-300 dark:border-blue-800
                                                  hover:bg-blue-300 dark:hover:bg-blue-900/50 active:scale-95
                                                  shadow-sm hover:shadow-md transition-all duration-200 group/btn"
                                           title="Edit">
                                            <svg class="w-5 h-5 group-hover/btn:scale-110 transition-transform" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                 viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M16.862 3.487a2.121 2.121 0 013 3L7.5 18.848 4 20l1.152-3.5L16.862 3.487z" />
                                            </svg>
                                        </a>

                                        <!-- Delete Icon -->
                                        <form action="{{ route('admin.students.destroy', $student) }}" method="POST"
                                              onsubmit="return confirm('Yakin hapus siswa ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center justify-center w-10 h-10 rounded-lg
                                                           bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 border border-red-300 dark:border-red-800
                                                           hover:bg-red-200 dark:hover:bg-red-900/50 active:scale-95
                                                           shadow-sm hover:shadow-md transition-all duration-200 group/btn"
                                                    title="Delete">
                                                <svg class="w-5 h-5 group-hover/btn:scale-110 transition-transform" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                     viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862
                                                             a2 2 0 01-1.995-1.858L5 7
                                                             m5 4v6m4-6v6
                                                             M9 7h6m2 0H7m3-3h4
                                                             a1 1 0 011 1v1H9V5
                                                             a1 1 0 011-1z" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-16">
                                    <div class="flex flex-col items-center justify-center text-center">
                                        <div class="rounded-full bg-[#bfdbfe] dark:bg-blue-900/30 p-6 mb-4 border-2 border-blue-300 dark:border-blue-800">
                                            <svg class="size-12 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M9 20H4v-2a3 3 0 015.356-1.857M12 12a4 4 0 100-8 4 4 0 000 8z"/>
                                            </svg>
                                        </div>
                                        <h3 class="text-lg font-semibold text-neutral-700 dark:text-neutral-300 mb-1">Belum Ada Data</h3>
                                        <p class="text-neutral-500 dark:text-neutral-400 mb-4">Data siswa belum tersedia. Mulai tambahkan siswa baru.</p>
                                        <a href="{{ route('admin.students.create') }}"
                                           class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-blue-500 to-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:from-blue-600 hover:to-blue-700 transition-all shadow-md hover:shadow-lg">
                                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                            </svg>
                                            Add Student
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