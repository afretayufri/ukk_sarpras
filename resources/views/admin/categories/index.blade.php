<x-layouts.app :title="__('Categories')">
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
                                  d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-white drop-shadow-lg">Categories</h1>
                        <p class="text-blue-100">Kelola data categories</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search & Action -->
        <div class="rounded-2xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 p-6 shadow-lg">
            <div class="flex flex-col lg:flex-row gap-4 items-start lg:items-center justify-between">

                <!-- Search -->
                <form action="{{ route('admin.categories.index') }}" method="GET"
                      class="flex flex-col sm:flex-row gap-3 items-center flex-1 w-full lg:w-auto">
                    <div class="relative w-full sm:max-w-md">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 size-5 text-neutral-400"
                             xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.3-4.3"></path>
                        </svg>

                        <input type="text" name="keywords" value="{{ $keywords ?? '' }}"
                               placeholder="Cari category..."
                               class="w-full rounded-xl border-2 border-neutral-200 dark:border-neutral-700
                               bg-neutral-50 dark:bg-neutral-800 py-3 pl-12 pr-4 text-sm
                               focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 focus:bg-white
                               transition-all duration-200">
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600
                                px-5 py-3 text-sm font-semibold text-white hover:from-blue-600 hover:to-blue-700
                                focus:ring-2 focus:ring-blue-500/40 active:scale-95 transition-all shadow-md hover:shadow-lg">
                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21-4.3-4.3"></path>
                            </svg>
                            Cari
                        </button>

                        @if (!empty($keywords))
                            <a href="{{ route('admin.categories.index') }}"
                               class="inline-flex items-center gap-2 rounded-xl border-2 border-neutral-300
                               px-5 py-3 text-sm font-medium hover:bg-neutral-50 active:scale-95 transition-all">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>

                <!-- Add Category -->
                <a href="{{ route('admin.categories.create') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600
                   px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-500/50
                   hover:shadow-xl hover:shadow-blue-500/60 hover:from-blue-600 hover:to-blue-700 hover:scale-105
                   active:scale-95 transition-all">
                    <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Category
                </a>
            </div>
        </div>

        <!-- Table -->
        <div class="rounded-2xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 overflow-hidden shadow-lg">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gradient-to-r from-blue-50 to-blue-100 border-b-2 border-blue-200">
                        <tr>
                            <th class="px-6 py-4 text-center font-semibold text-blue-900 w-16">No</th>
                            <th class="px-6 py-4 text-left font-semibold text-blue-900">Nama Category</th>
                            <th class="px-6 py-4 text-center font-semibold text-blue-900">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-neutral-200">
                        @forelse($data as $category)
                            <tr class="hover:bg-[#bfdbfe]/30 transition-all duration-200 group">
                                <td class="px-6 py-4 text-center">
                                    <div class="inline-flex items-center justify-center w-10 h-10 rounded-lg
                                                bg-[#bfdbfe] font-bold text-blue-700 group-hover:bg-blue-300
                                                transition-all shadow-sm">
                                        {{ $loop->iteration + ($data->firstItem() - 1) }}
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <p class="font-semibold text-neutral-900">{{ $category->name }}</p>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-2">

                                        <!-- Edit -->
                                        <a href="{{ route('admin.categories.edit', $category) }}"
                                           class="inline-flex items-center justify-center w-10 h-10 rounded-lg
                                           bg-[#bfdbfe] text-blue-700 border border-blue-300
                                           hover:bg-blue-300 active:scale-95 shadow-sm hover:shadow-md transition-all">
                                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                 viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M16.862 3.487a2.121 2.121 0 013 3L7.5 18.848 4 20l1.152-3.5L16.862 3.487z"/>
                                            </svg>
                                        </a>

                                        <!-- Delete -->
                                        <button onclick="openDeleteModal('{{ $category->id }}', '{{ $category->name }}')"
                                                class="inline-flex items-center justify-center w-10 h-10 rounded-lg
                                                bg-red-100 text-red-700 border border-red-300
                                                hover:bg-red-200 active:scale-95 shadow-sm hover:shadow-md transition-all">
                                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                 viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862
                                                      a2 2 0 01-1.995-1.858L5 7
                                                      m5 4v6m4-6v6
                                                      M9 7h6m2 0H7m3-3h4"/>
                                            </svg>
                                        </button>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-16 text-center text-neutral-500">
                                    Data categories belum ada
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4">
                {{ $data->links() }}
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div id="delete-modal" class="hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-8 w-full max-w-md shadow-2xl">
            <h3 class="text-xl font-bold mb-2 text-neutral-800">Hapus Category</h3>
            <p class="mb-6 text-neutral-600">
                Yakin hapus <span id="delete-item-name" class="font-semibold"></span>?
            </p>

            <div class="flex gap-3">
                <button onclick="closeDeleteModal()"
                        class="flex-1 rounded-xl border-2 py-3 hover:bg-neutral-50 transition-all">
                    Batal
                </button>

                <form id="delete-form" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full rounded-xl bg-red-600 hover:bg-red-700 text-white py-3 transition-all">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openDeleteModal(id, name) {
            document.getElementById('delete-item-name').textContent = name;
            document.getElementById('delete-form').action = '/admin/categories/' + id;
            document.getElementById('delete-modal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
        }
    </script>
</x-layouts.app>
