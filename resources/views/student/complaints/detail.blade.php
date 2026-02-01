<x-layouts.app :title="__('Detail Pengaduan')">
    <div class="flex flex-col gap-6">
        <x-alert />

        <!-- Header -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-500 via-blue-600 to-blue-700 p-8 shadow-2xl">
            <div class="absolute inset-0 bg-grid-white/[0.05] bg-[size:20px_20px]"></div>
            <div class="absolute -right-10 -top-10 size-40 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute -bottom-10 -left-10 size-40 rounded-full bg-white/10 blur-3xl"></div>

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-white drop-shadow-lg">Detail Pengaduan</h1>
                    <p class="text-blue-100 mt-1">Informasi lengkap mengenai pengaduan Anda</p>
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

        <!-- Detail Card -->
        <div class="bg-white dark:bg-neutral-900 rounded-2xl shadow-lg border p-8 flex flex-col gap-6">

            <!-- Kategori -->
            <div class="flex flex-col gap-1">
                <span class="text-sm text-gray-500">Kategori</span>
                <span class="font-medium dark:text-white">{{ $complaint->category->name ?? '-' }}</span>
            </div>

            <!-- Lokasi -->
            <div class="flex flex-col gap-1">
                <span class="text-sm text-gray-500">Lokasi</span>
                <span class="font-medium dark:text-white">{{ $complaint->location }}</span>
            </div>

            <!-- Deskripsi -->
            <div class="flex flex-col gap-1">
                <span class="text-sm text-gray-500">Deskripsi</span>
                <p class="dark:text-white whitespace-pre-line bg-neutral-50 dark:bg-neutral-800 p-4 rounded-xl border border-neutral-200 dark:border-neutral-700">
                    {{ $complaint->description }}
                </p>
            </div>

            <!-- Gambar -->
            @if ($complaint->image)
                <div class="flex flex-col gap-1">
                    <span class="text-sm text-gray-500">Foto</span>
                    <img src="{{ asset('storage/' . $complaint->image) }}"
                        class="rounded-xl max-w-md border shadow-sm">
                </div>
            @endif

            <!-- Status -->
            <div class="flex flex-col gap-1">
                <span class="text-sm text-gray-500">Status</span>
                @php
                    $status = $complaint->aspiration?->status ?? 1;

                    $statusLabel = match ($status) {
                        1 => 'Menunggu',
                        2 => 'Diproses',
                        3 => 'Selesai',
                        default => 'Tidak Diketahui',
                    };

                    $statusColor = match ($status) {
                        1 => 'bg-yellow-100 text-yellow-800',
                        2 => 'bg-blue-100 text-blue-800',
                        3 => 'bg-green-100 text-green-800',
                        default => 'bg-gray-100 text-gray-800',
                    };
                @endphp

                <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold {{ $statusColor }}">
                    {{ $statusLabel }}
                </span>
            </div>

            <!-- Feedback Admin -->
            @if ($complaint->aspiration && $complaint->aspiration->feedback)
                <div class="flex flex-col gap-1">
                    <span class="text-sm text-gray-500">Feedback Admin</span>
                    <p class="dark:text-white whitespace-pre-line bg-neutral-50 dark:bg-neutral-800 p-4 rounded-xl border border-neutral-200 dark:border-neutral-700">
                        {{ $complaint->aspiration->feedback }}
                    </p>
                </div>
            @endif

            <!-- Tanggal -->
            <div class="flex flex-col gap-1">
                <span class="text-sm text-gray-500">Tanggal Pengaduan</span>
                <span class="dark:text-white">{{ $complaint->created_at->format('d M Y H:i') }}</span>
            </div>

        </div>
    </div>
</x-layouts.app>
