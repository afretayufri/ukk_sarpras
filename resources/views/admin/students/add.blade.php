<x-layouts.app :title="__('Tambah Siswa')">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @include('partials.head')

        <div class="md:col-span-2">
            <x-alert />
        </div>

        <div
            class="bg-white overflow-hidden shadow-2xl rounded-2xl dark:bg-neutral-800
                   border border-blue-100 dark:border-neutral-700">

            {{-- Header --}}
            <div
                class="px-6 py-5 border-b-2 border-blue-200 dark:border-neutral-700
                       flex items-center
                       bg-gradient-to-r from-blue-50 to-blue-100
                       dark:from-neutral-800 dark:to-neutral-900">

                <a href="{{ route('admin.students.index') }}"
                   class="py-3 px-3 inline-flex items-center gap-x-2 text-xl rounded-xl
                          border-2 border-blue-200 bg-white text-blue-700 shadow-md
                          hover:bg-blue-50 hover:border-blue-300
                          dark:bg-neutral-800 dark:border-neutral-700 dark:text-white
                          dark:hover:bg-neutral-700
                          transition-all active:scale-95">
                    <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="m12 19-7-7 7-7" />
                        <path d="M19 12H5" />
                    </svg>
                </a>

                <div class="ms-3">
                    <h2 class="text-2xl font-bold text-blue-900 dark:text-neutral-200">
                        Tambah Siswa
                    </h2>
                </div>
            </div>

            {{-- Form --}}
            <form class="p-8" action="{{ route('admin.students.store') }}" method="POST">
                @csrf

                <div class="space-y-6">

                    {{-- Nama --}}
                    <div>
                        <label class="block text-sm font-semibold mb-3 text-neutral-800 dark:text-white">
                            Nama Siswa <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            class="py-3.5 px-4 w-full border-2 rounded-xl text-sm
                                   border-neutral-200 focus:border-blue-500
                                   focus:ring-2 focus:ring-blue-500/40
                                   dark:bg-neutral-900 dark:border-neutral-700 dark:text-white
                                   transition-all
                                   @error('name') border-red-500 focus:ring-red-500 @enderror">
                        @error('name')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="block text-sm font-semibold mb-3 text-neutral-800 dark:text-white">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                            class="py-3.5 px-4 w-full border-2 rounded-xl text-sm
                                   border-neutral-200 focus:border-blue-500
                                   focus:ring-2 focus:ring-blue-500/40
                                   dark:bg-neutral-900 dark:border-neutral-700 dark:text-white
                                   transition-all
                                   @error('email') border-red-500 focus:ring-red-500 @enderror">
                        @error('email')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- NISN --}}
                    <div>
                        <label class="block text-sm font-semibold mb-3 text-neutral-800 dark:text-white">
                            NISN <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nisn" value="{{ old('nisn') }}" required
                            class="py-3.5 px-4 w-full border-2 rounded-xl text-sm
                                   border-neutral-200 focus:border-blue-500
                                   focus:ring-2 focus:ring-blue-500/40
                                   dark:bg-neutral-900 dark:border-neutral-700 dark:text-white
                                   transition-all
                                   @error('nisn') border-red-500 focus:ring-red-500 @enderror">
                        @error('nisn')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kelas --}}
                    <div>
                        <label class="block text-sm font-semibold mb-3 text-neutral-800 dark:text-white">
                            Kelas <span class="text-red-500">*</span>
                        </label>
                        <select name="classroom_id" required
                            class="py-3.5 px-4 w-full border-2 rounded-xl text-sm
                                   border-neutral-200 focus:border-blue-500
                                   focus:ring-2 focus:ring-blue-500/40
                                   dark:bg-neutral-900 dark:border-neutral-700 dark:text-white
                                   transition-all
                                   @error('classroom_id') border-red-500 focus:ring-red-500 @enderror">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach ($classrooms as $classroom)
                                <option value="{{ $classroom->id }}"
                                    {{ old('classroom_id') == $classroom->id ? 'selected' : '' }}>
                                    {{ $classroom->class_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('classroom_id')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Footer --}}
                <div
                    class="mt-8 pt-6 border-t-2 border-neutral-200 dark:border-neutral-700
                           flex gap-3">

                    <a href="{{ route('admin.students.index') }}"
                       class="py-3 px-5 inline-flex items-center gap-x-2 text-sm font-semibold
                              rounded-xl border-2 border-neutral-300 bg-white text-neutral-700
                              hover:bg-neutral-50 hover:border-neutral-400
                              dark:bg-transparent dark:border-neutral-700 dark:text-neutral-300
                              dark:hover:bg-neutral-800
                              transition-all active:scale-95">
                        Batal
                    </a>

                    <button type="submit"
                        class="py-3 px-5 inline-flex items-center gap-x-2 text-sm font-semibold
                               rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 text-white
                               hover:from-blue-600 hover:to-blue-700
                               focus:ring-2 focus:ring-blue-500/40
                               shadow-lg shadow-blue-500/30
                               hover:shadow-xl hover:shadow-blue-500/40
                               transition-all active:scale-95">
                        Simpan Data
                    </button>
                </div>

            </form>
        </div>
    </div>
    @fluxScripts
</x-layouts.app>
