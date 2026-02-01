<x-layouts.app.sidebar :title="$title ?? null">
    <flux:main class="bg-white">
        {{ $slot }}
    </flux:main>
    @stack('scripts')


    

</x-layouts.app.sidebar>
