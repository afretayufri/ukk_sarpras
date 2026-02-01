<x-layouts.app :title="__('Edit Task Category')">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Alert Component -->
        <div class="md:col-span-2">
            <x-alert />
        </div>

        <div
            class="bg-white overflow-hidden shadow-2xl rounded-2xl dark:bg-neutral-800 border border-blue-100 dark:border-neutral-700">
            <div class="px-6 py-5 border-b-2 border-blue-200 dark:border-neutral-700 flex items-center bg-gradient-to-r from-blue-50 to-blue-100 dark:from-neutral-800 dark:to-neutral-900">
                <a navigate href="{{ route('admin.classrooms.index') }}"
                    class="py-3 px-3 inline-flex items-center gap-x-2 text-xl rounded-xl border-2 border-blue-200 bg-white text-blue-700 shadow-md hover:bg-blue-50 hover:border-blue-300 focus:outline-hidden focus:bg-blue-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700 cursor-pointer transition-all active:scale-95">
                    <svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" width="90" height="90"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="m12 19-7-7 7-7" />
                        <path d="M19 12H5" />
                    </svg>
                </a>
                <div class="ms-3">
                    <h2 class="text-2xl font-bold text-blue-900 dark:text-neutral-200">
                        Edit Kelas
                    </h2>
                 
                </div>
            </div>

            <form id="edit-form" class="p-8" navigate-form
                action="{{ route('admin.classrooms.update', $classroom) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    {{-- Name --}}
                    <div>
                        <label for="class_name" class="block text-sm font-semibold mb-3 text-neutral-800 dark:text-white">
                            Nama kelas <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" id="class_name" name="class_name"
                                value="{{ old('class_name', $classroom->class_name) }}"
                                class="py-3.5 px-4 block w-full border-2 border-neutral-200 rounded-xl text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/40 dark:bg-neutral-900 dark:border-neutral-700 transition-all
                                    @error('class_name') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror"
                                placeholder="Contoh: X RPL 1" required>
                            @error('class_name')
                                <div class="absolute inset-y-0 end-0 flex items-center pointer-events-none pe-3">
                                    <svg class="size-5 text-red-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                            @enderror
                        </div>

                        @error('class_name')
                            <p class="text-sm text-red-600 mt-2 flex items-center gap-1" id="class_name-error">
                                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                        
                    </div>
                </div>

                {{-- Footer --}}
                <div class="mt-8 pt-6 border-t-2 border-neutral-200 dark:border-neutral-700 flex justify-start gap-x-3">
                    <a navigate href="{{ route('admin.classrooms.index') }}"
                        class="py-3 px-5 inline-flex items-center gap-x-2 text-sm font-semibold rounded-xl border-2 border-neutral-300 bg-white text-neutral-700 shadow-sm hover:bg-neutral-50 hover:border-neutral-400 disabled:opacity-50 disabled:pointer-events-none focus:outline-none focus:bg-neutral-50 dark:bg-transparent dark:border-neutral-700 dark:text-neutral-300 dark:hover:bg-neutral-800 transition-all active:scale-95">
                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Batal
                    </a>
                    <button type="submit"
                        class="py-3 px-5 inline-flex items-center gap-x-2 text-sm font-semibold rounded-xl border border-transparent bg-gradient-to-r from-blue-500 to-blue-600 text-white hover:from-blue-600 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40 disabled:opacity-50 disabled:pointer-events-none cursor-pointer shadow-lg shadow-blue-500/30 hover:shadow-xl hover:shadow-blue-500/40 transition-all active:scale-95">
                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="12 3 20 7.5 20 16.5 12 21 4 16.5 4 7.5 12 3"></polyline>
                            <line x1="12" y1="12" x2="20" y2="7.5"></line>
                            <line x1="12" y1="12" x2="12" y2="21"></line>
                            <line x1="12" y1="12" x2="4" y2="7.5"></line>
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

</x-layouts.app>