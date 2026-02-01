<x-layouts.app :title="__('Edit Siswa')">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        {{-- Alert --}}
        <div class="md:col-span-2">
            <x-alert />
        </div>

        <div
            class="bg-white overflow-hidden shadow-2xl rounded-2xl dark:bg-neutral-800 border border-blue-100 dark:border-neutral-700">

            {{-- Header --}}
            <div
                class="px-6 py-5 border-b-2 border-blue-200 dark:border-neutral-700 flex items-center
                       bg-gradient-to-r from-blue-50 to-blue-100 dark:from-neutral-800 dark:to-neutral-900">

                <a navigate href="{{ route('admin.students.index') }}"
                    class="py-3 px-3 inline-flex items-center gap-x-2 text-xl rounded-xl
                           border-2 border-blue-200 bg-white text-blue-700 shadow-md
                           hover:bg-blue-50 hover:border-blue-300 transition-all active:scale-95">
                    <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m12 19-7-7 7-7" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5" />
                    </svg>
                </a>

                <div class="ms-3">
                    <h2 class="text-2xl font-bold text-blue-900 dark:text-neutral-200">
                        Edit Siswa
                    </h2>
                </div>
            </div>

            {{-- Form --}}
            <form class="p-8" action="{{ route('admin.students.update', $student) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-6">

                    {{-- Nama --}}
                    <div>
                        <label class="block text-sm font-semibold mb-3">
                            Nama Siswa <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name"
                            value="{{ old('name', $student->user->name) }}"
                            class="py-3.5 px-4 block w-full border-2 rounded-xl text-sm
                                   focus:border-blue-500 focus:ring-2 focus:ring-blue-500/40
                                   @error('name') border-red-500 focus:ring-red-500 @enderror"
                            required>
                        @error('name')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="block text-sm font-semibold mb-3">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" name="email"
                            value="{{ old('email', $student->user->email) }}"
                            class="py-3.5 px-4 block w-full border-2 rounded-xl text-sm
                                   focus:border-blue-500 focus:ring-2 focus:ring-blue-500/40
                                   @error('email') border-red-500 focus:ring-red-500 @enderror"
                            required>
                        @error('email')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kelas --}}
                    <div>
                        <label class="block text-sm font-semibold mb-3">
                            Kelas <span class="text-red-500">*</span>
                        </label>
                        <select name="classroom_id" required
                            class="py-3.5 px-4 block w-full border-2 rounded-xl text-sm
                                   focus:border-blue-500 focus:ring-2 focus:ring-blue-500/40">
                            @foreach ($classrooms as $classroom)
                                <option value="{{ $classroom->id }}"
                                    {{ old('classroom_id', $student->classroom_id) == $classroom->id ? 'selected' : '' }}>
                                    {{ $classroom->class_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('classroom_id')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- NISN --}}
                    <div>
                        <label class="block text-sm font-semibold mb-3">
                            NISN <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nisn"
                            value="{{ old('nisn', $student->nisn) }}"
                            class="py-3.5 px-4 block w-full border-2 rounded-xl text-sm
                                   focus:border-blue-500 focus:ring-2 focus:ring-blue-500/40
                                   @error('nisn') border-red-500 focus:ring-red-500 @enderror"
                            required>
                        @error('nisn')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Footer --}}
                <div class="mt-8 pt-6 border-t-2 border-neutral-200 dark:border-neutral-700 flex gap-x-3">
                    <a navigate href="{{ route('admin.students.index') }}"
                        class="py-3 px-5 inline-flex items-center gap-x-2 text-sm font-semibold
                               rounded-xl border-2 bg-white shadow-sm
                               hover:bg-neutral-50 transition-all active:scale-95">
                        Batal
                    </a>

                    <button type="submit"
                        class="py-3 px-5 inline-flex items-center gap-x-2 text-sm font-semibold
                               rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 text-white
                               shadow-lg shadow-blue-500/30 hover:shadow-xl transition-all active:scale-95">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-layouts.app>
