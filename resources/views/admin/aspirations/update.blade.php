<x-layouts.app :title="__('Update Aspirasi')">
    <div class="flex flex-col gap-8 h-full w-full">
        @include('partials.head')
        <x-alert />

        {{-- HEADER --}}
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-500 via-blue-600 to-blue-700 p-8 shadow-2xl">
            <div class="absolute inset-0 bg-grid-white/[0.05] bg-[size:20px_20px]"></div>
            <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-white/20 backdrop-blur-md rounded-2xl border border-white/20">
                        <svg class="size-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-white drop-shadow-lg">Tanggapi Aspirasi</h1>
                        <p class="text-blue-100 mt-1">Perbarui status dan berikan tanggapan atas aspirasi siswa</p>
                    </div>
                </div>

                <a href="{{ route('admin.aspirations.index') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/20 text-white text-sm font-semibold transition-all shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24"
                         stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        {{-- FORM --}}
        <form action="{{ route('admin.aspirations.update', $aspiration) }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            @csrf
            @method('PUT')

            {{-- LEFT: Informasi Pengaduan --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="rounded-2xl bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-700 shadow-md p-6 space-y-6">
                    <h3 class="text-[11px] font-black text-neutral-400 uppercase tracking-widest">Informasi Pengaduan</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                        <div>
                            <p class="text-neutral-400 text-xs font-black uppercase">Nama Siswa</p>
                            <p class="font-bold text-neutral-800 dark:text-white">{{ $aspiration->complaint?->student?->user?->name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-neutral-400 text-xs font-black uppercase">Kategori</p>
                            <p class="font-bold text-neutral-800 dark:text-white">{{ $aspiration->complaint?->category?->name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-neutral-400 text-xs font-black uppercase">Lokasi</p>
                            <p class="font-bold text-neutral-800 dark:text-white">{{ $aspiration->complaint?->location ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-neutral-400 text-xs font-black uppercase">Tanggal Laporan</p>
                            <p class="font-bold text-neutral-800 dark:text-white">{{ $aspiration->complaint?->created_at?->format('d M Y, H:i') ?? '-' }}</p>
                        </div>
                    </div>

                    <div>
                        <p class="text-neutral-400 text-xs font-black uppercase mb-2">Deskripsi</p>
                        <div class="p-5 bg-neutral-50 dark:bg-neutral-800/50 rounded-2xl border border-neutral-100 dark:border-neutral-800 text-neutral-700 dark:text-neutral-300 text-sm leading-relaxed">
                            {{ $aspiration->complaint?->description ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT: Form Tanggapan --}}
            <div class="space-y-6">
                <div class="rounded-2xl bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-700 shadow-md p-6 space-y-6">
                    <h3 class="text-[11px] font-black text-neutral-400 uppercase tracking-widest">Tanggapan Petugas</h3>

                    {{-- Status --}}
                    <div>
                        <label class="block text-xs font-black uppercase text-neutral-400 mb-2">Status Aspirasi</label>
                        <select name="status" class="w-full rounded-xl border border-neutral-300 dark:border-neutral-700 bg-white dark:bg-neutral-900 focus:border-blue-500 focus:ring-blue-500 text-sm font-semibold">
                            <option value="1" {{ $aspiration->status == 1 ? 'selected' : '' }}>Pending</option>
                            <option value="2" {{ $aspiration->status == 2 ? 'selected' : '' }}>Proses</option>
                            <option value="3" {{ $aspiration->status == 3 ? 'selected' : '' }}>Selesai</option>
                        </select>
                        @error('status')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Feedback --}}
                    <div>
                        <label class="block text-xs font-black uppercase text-neutral-400 mb-2">Feedback</label>
                        <textarea name="feedback" rows="5" placeholder="Tuliskan tanggapan untuk siswa..." class="w-full rounded-xl border border-neutral-300 dark:border-neutral-700 bg-white dark:bg-neutral-900 focus:border-blue-500 focus:ring-blue-500 text-sm">{{ old('feedback', $aspiration->feedback) }}</textarea>
                        @error('feedback')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.aspirations.index') }}" class="px-5 py-2.5 rounded-xl bg-neutral-100 dark:bg-neutral-800 text-neutral-700 dark:text-neutral-300 text-sm font-bold hover:bg-neutral-200 dark:hover:bg-neutral-700 transition-shadow shadow-sm">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-black shadow-lg shadow-blue-600/20 transition-all active:scale-95">
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-layouts.app>
