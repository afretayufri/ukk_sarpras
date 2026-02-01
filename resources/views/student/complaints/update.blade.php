<x-layouts.app :title="__('Edit Pengaduan')">
    <div class="flex flex-col gap-6">
        <x-alert />

        <!-- Header -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-500 via-blue-600 to-blue-700 p-8 shadow-2xl">
            <div class="absolute inset-0 bg-grid-white/[0.05] bg-[size:20px_20px]"></div>
            <div class="absolute -right-10 -top-10 size-40 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute -bottom-10 -left-10 size-40 rounded-full bg-white/10 blur-3xl"></div>

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-white drop-shadow-lg">Edit Pengaduan</h1>
                    <p class="text-blue-100 mt-1">Perbarui detail pengaduan Anda dengan mudah</p>
                </div>

                <a href="{{ route('student.complaints.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/20 text-white text-sm font-semibold transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="size-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white dark:bg-neutral-900 rounded-2xl shadow-lg border p-8 flex flex-col gap-6">
            <form action="{{ route('student.complaints.update', $complaint->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6">
                @csrf
                @method('PUT')

                <!-- Kategori -->
                <div class="flex flex-col gap-2">
                    <label class="text-sm font-semibold text-neutral-700 dark:text-neutral-300">Kategori *</label>
                    <select name="category_id" required
                        class="w-full rounded-xl border-2 border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 p-3 text-sm focus:ring-blue-500 focus:border-blue-500">
                        @foreach ($category as $item)
                            <option value="{{ $item->id }}" {{ $complaint->category_id == $item->id ? 'selected' : '' }}>
                                {{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Lokasi -->
                <div class="flex flex-col gap-2">
                    <label class="text-sm font-semibold text-neutral-700 dark:text-neutral-300">Lokasi *</label>
                    <input type="text" name="location" required value="{{ old('location', $complaint->location) }}"
                        class="w-full rounded-xl border-2 border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 p-3 text-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Deskripsi -->
                <div class="flex flex-col gap-2">
                    <label class="text-sm font-semibold text-neutral-700 dark:text-neutral-300">Deskripsi *</label>
                    <textarea name="description" rows="4" required
                        class="w-full rounded-xl border-2 border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 p-3 text-sm focus:ring-blue-500 focus:border-blue-500">{{ old('description', $complaint->description) }}</textarea>
                </div>

                <!-- Foto Lama -->
                @if ($complaint->image)
                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-semibold text-neutral-700 dark:text-neutral-300">Foto Saat Ini</label>
                        <img src="{{ asset('storage/' . $complaint->image) }}" class="rounded-xl max-w-xs border shadow-sm">
                    </div>
                @endif

                <!-- Upload Gambar Baru -->
                <div class="flex flex-col gap-2">
                    <label class="text-sm font-semibold text-neutral-700 dark:text-neutral-300">Ganti Foto (Opsional)</label>
                    <input type="file" name="image"
                        class="block w-full text-sm text-neutral-500 dark:text-neutral-400
                               file:mr-4 file:py-3 file:px-6
                               file:rounded-xl file:border-0
                               file:text-sm file:font-semibold
                               file:bg-blue-50 file:text-blue-700
                               hover:file:bg-blue-100
                               dark:file:bg-neutral-800 dark:file:text-neutral-300
                               cursor-pointer transition-all">
                </div>

                <!-- Footer Buttons -->
                <div class="flex gap-2 justify-end pt-4">
                    <a href="{{ route('student.complaints.index') }}"
                       class="px-6 py-2 rounded-xl border border-neutral-300 text-sm font-medium hover:bg-neutral-50 dark:hover:bg-neutral-800 transition-all">
                        Batal
                    </a>

                    <button type="submit"
                        class="px-6 py-2 rounded-xl bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 text-white font-semibold shadow-lg hover:scale-[1.02] active:scale-[0.98] transition-all">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
