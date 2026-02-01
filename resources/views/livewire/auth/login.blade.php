<x-layouts.auth>
    <div class=" flex items-center justify-center px-6 overflow-hidden">

        <div
            class="w-full max-w-6xl h-[90vh] bg-white rounded-2xl shadow-lg overflow-hidden
               grid grid-cols-1 md:grid-cols-2">



            {{-- KIRI: ILUSTRASI --}}
            <div class="hidden md:flex items-center justify-center bg-blue-200">
                <img src="/assets/image/login.png" alt="Login Illustration" class="w-80 lg:w-96">
            </div>

            {{-- BUTTON BACK --}}
            <button onclick="history.back()"
                class="absolute top-6 left-6 z-50 flex items-center gap-2
               px-4 py-2 rounded-xl
               bg-white/80 backdrop-blur
               text-blue-600 font-semibold
               shadow-md hover:bg-blue-100 transition">
                ← Kembali
            </button>

            <div class="flex items-center justify-center px-6 overflow-hidden">

                {{-- KANAN : FORM (ISI ASLI, TIDAK DIUBAH) --}}
                <div class="flex items-center justify-center">
                    <div class="w-full max-w-md px-6">
                        <div class="flex flex-col gap-6">
                            <x-auth-header :title="__('Masuk ke akun Anda')" :description="__('Masukkan email dan kata sandi Anda di bawah ini.')" />

                            <x-auth-session-status class="text-center" :status="session('status')" />

                            <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
                                @csrf

                                <flux:input name="email" :label="__('Alamat email')" :value="old('email')"
                                    type="email" required autofocus autocomplete="email"
                                    placeholder="email@example.com" />

                                @error('email')
                                    <p class="text-red-500 text-sm">{{ $message }}</p>
                                @enderror

                                <div class="relative">
                                    <flux:input name="password" :label="__('Password')" type="password" required
                                        autocomplete="current-password" :placeholder="__('Password')" viewable />

                                    @error('password')
                                        <p class="text-red-500 text-sm">{{ $message }}</p>
                                    @enderror

                                    @if (Route::has('password.request'))
                                        <flux:link class="absolute top-0 end-0 text-sm"
                                            :href="route('password.request')" wire:navigate>
                                            {{ __('lupa kata sandi?') }}
                                        </flux:link>
                                    @endif
                                </div>

                                <button type="submit"
                                    class="w-full rounded-xl px-6 py-3
                                                bg-[#bfdbfe]
                                                text-blue-900 font-semibold
                                                shadow-sm
                                                transition
                                                hover:bg-[#93c5fd]
                                                active:scale-95">
                                    Log in
                                </button>


                        </div>
                        </form>

                        @if (Route::has('register'))
                            <div class="space-x-1 text-sm text-center text-zinc-600 dark:text-zinc-400">
                                <span>{{ __('
                                Belum punya akun??') }}</span>
                                <flux:link :href="route('register')" wire:navigate>
                                    {{ __('Sign up') }}
                                </flux:link>
                            </div>
                        @endif
                    </div>
                    {{-- END CODE ASLI --}}
                </div>
            </div>

        </div>
    </div>
</x-layouts.auth>
