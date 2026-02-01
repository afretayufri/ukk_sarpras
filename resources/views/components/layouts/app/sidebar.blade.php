<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-zinc-100 dark:bg-zinc-900 antialiased">

    <flux:sidebar sticky collapsible="mobile"
        class="
        border-e border-zinc-200 dark:border-zinc-700
        bg-white dark:bg-zinc-900
        shadow-sm
        transition-all duration-300
    ">

        {{-- SIDEBAR NAV --}}
        <flux:sidebar.nav>
            <flux:sidebar.group :heading="__('')" class="grid gap-1 px-2 text-zinc-600 dark:text-zinc-400">

                {{-- Logo SVG & Teks Sebelah --}}
                <div class="flex items-center gap-2 py-2">
                    {{-- Logo SVG --}}
                    <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" width="60" height="60">
                        <defs>
                            <linearGradient id="blueGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#bfdbfe;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#bfdbfe;stop-opacity:1" />
                            </linearGradient>

                            <linearGradient id="indigoGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#bfdbfe;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#bfdbfe;stop-opacity:1" />
                            </linearGradient>

                            <linearGradient id="goldAccent" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#bfdbfe;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#bfdbfe;stop-opacity:1" />
                            </linearGradient>

                            <filter id="shadow" x="-50%" y="-50%" width="200%" height="200%">
                                <feGaussianBlur in="SourceAlpha" stdDeviation="3" />
                                <feOffset dx="0" dy="2" result="offsetblur" />
                                <feComponentTransfer>
                                    <feFuncA type="linear" slope="0.3" />
                                </feComponentTransfer>
                                <feMerge>
                                    <feMergeNode />
                                    <feMergeNode in="SourceGraphic" />
                                </feMerge>
                            </filter>
                        </defs>

                        <circle cx="100" cy="100" r="95" fill="url(#blueGrad)" opacity="0.05" />

                        <g transform="translate(100, 90)" filter="url(#shadow)">
                            <rect x="-35" y="-30" width="70" height="60" rx="4" fill="url(#blueGrad)" />
                            <rect x="-26" y="-20" width="12" height="10" rx="2" fill="white"
                                opacity="0.9" />
                            <rect x="-8" y="-20" width="12" height="10" rx="2" fill="white"
                                opacity="0.9" />
                            <rect x="10" y="-20" width="12" height="10" rx="2" fill="white"
                                opacity="0.9" />
                            <rect x="-26" y="-5" width="12" height="10" rx="2" fill="white"
                                opacity="0.9" />
                            <rect x="-8" y="-5" width="12" height="10" rx="2" fill="white"
                                opacity="0.9" />
                            <rect x="10" y="-5" width="12" height="10" rx="2" fill="white"
                                opacity="0.9" />
                            <rect x="-9" y="10" width="18" height="20" rx="2" fill="url(#indigoGrad)" />
                            <circle cx="0" cy="20" r="1.5" fill="url(#goldAccent)" />
                            <polygon points="-40,-32 0,-50 40,-32" fill="url(#indigoGrad)" />
                            <circle cx="42" cy="-42" r="10" fill="url(#goldAccent)" />
                            <text x="42" y="-38" font-family="Arial, sans-serif" font-size="12" font-weight="bold"
                                fill="white" text-anchor="middle">S</text>
                            <g transform="translate(-48, 0) scale(0.6)" opacity="0.9">
                                <rect x="-3" y="-12" width="6" height="20" rx="2"
                                    fill="url(#goldAccent)" />
                                <circle cx="0" cy="-12" r="5" fill="url(#goldAccent)" />
                                <circle cx="0" cy="8" r="6" fill="url(#goldAccent)" />
                                <circle cx="0" cy="8" r="3" fill="white" />
                            </g>
                            <g transform="translate(48, 0) scale(0.6) rotate(15)" opacity="0.9">
                                <circle cx="0" cy="0" r="8" fill="url(#goldAccent)" />
                                <circle cx="0" cy="0" r="4" fill="white" />
                                <rect x="-2" y="-10" width="4" height="20" rx="1"
                                    fill="url(#goldAccent)" />
                                <rect x="-10" y="-2" width="20" height="4" rx="1"
                                    fill="url(#goldAccent)" />
                            </g>
                        </g>
                    </svg>

                    {{-- Tulisan Sebelah --}}
                    <div class="flex flex-col justify-center">
                        <span class="font-bold text-blue-200 text-lg">SARPRASKU</span>
                    </div>
                </div>



                {{-- DASHBOARD (ROLE BASED) --}}
                @if (auth()->user()->access_type == \App\Constants\UserConst::ADMIN)
                    <flux:sidebar.item icon="home" :href="route('admin.dashboard')"
                        :current="request()->routeIs('admin.dashboard')" wire:navigate
                        class="
                        rounded-xl px-3 py-2
                        transition
                        hover:bg-blue-50 dark:hover:bg-zinc-800
                        data-[active=true]:bg-blue-100
                        data-[active=true]:text-blue-600
                        dark:data-[active=true]:bg-zinc-800
                    ">
                        {{ __('Dashboard') }}
                    </flux:sidebar.item>
                @endif

                @if (auth()->user()->access_type == \App\Constants\UserConst::STUDENT)
                    <flux:sidebar.item icon="home" :href="route('student.dashboard')"
                        :current="request()->routeIs('student.dashboard')" wire:navigate
                        class="
                        rounded-xl px-3 py-2
                        transition
                        hover:bg-blue-50 dark:hover:bg-zinc-800
                        data-[active=true]:bg-blue-100
                        data-[active=true]:text-blue-600
                        dark:data-[active=true]:bg-zinc-800
                    ">
                        {{ __('Dashboard') }}
                    </flux:sidebar.item>
                @endif

                {{-- ADMIN MENU --}}
                @if (auth()->user()->access_type == \App\Constants\UserConst::ADMIN)
                    <flux:sidebar.item icon="building-office" :href="route('admin.classrooms.index')"
                        :current="request()->routeIs('admin.classrooms.*')" wire:navigate
                        class="rounded-xl px-3 py-2 transition hover:bg-blue-50 dark:hover:bg-zinc-800">
                        {{ __('Kelas') }}
                    </flux:sidebar.item>

                    <flux:sidebar.item icon="user-group" :href="route('admin.students.index')"
                        :current="request()->routeIs('admin.students.*')" wire:navigate
                        class="rounded-xl px-3 py-2 transition hover:bg-blue-50 dark:hover:bg-zinc-800">
                        {{ __('Students') }}
                    </flux:sidebar.item>

                    <flux:sidebar.item icon="list-bullet" :href="route('admin.categories.index')"
                        :current="request()->routeIs('admin.categories.*')" wire:navigate
                        class="rounded-xl px-3 py-2 transition hover:bg-blue-50 dark:hover:bg-zinc-800">
                        {{ __('Categories') }}
                    </flux:sidebar.item>

                    <flux:sidebar.item icon="chat-bubble-left-right" :href="route('admin.aspirations.index')"
                        :current="request()->routeIs('admin.aspirations.*')" wire:navigate
                        class="rounded-xl px-3 py-2 transition hover:bg-blue-50 dark:hover:bg-zinc-800">
                        {{ __('Aspirations') }}
                    </flux:sidebar.item>
                @endif

                {{-- STUDENT MENU --}}
                @if (auth()->user()->access_type == \App\Constants\UserConst::STUDENT)
                    <flux:sidebar.item icon="chat-bubble-left-right" :href="route('student.complaints.index')"
                        :current="request()->routeIs('student.complaints.*')" wire:navigate
                        class="rounded-xl px-3 py-2 transition hover:bg-blue-50 dark:hover:bg-zinc-800">
                        {{ __('Complaint') }}
                    </flux:sidebar.item>
                @endif

            </flux:sidebar.group>
        </flux:sidebar.nav>

        <flux:spacer />

        <x-desktop-user-menu class="hidden lg:block px-3 pb-4 border-t border-zinc-200 dark:border-zinc-700"
            :name="auth()->user()->name" />
    </flux:sidebar>

    {{-- MOBILE HEADER --}}
    <flux:header class="lg:hidden bg-white dark:bg-zinc-900 shadow-sm">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

        <flux:spacer />

        <flux:dropdown position="top" align="end">
            <flux:profile :initials="auth()->user()->initials()" icon-trailing="chevron-down" />

            <flux:menu>
                <flux:menu.radio.group>
                    <div class="p-0 text-sm font-normal">
                        <div class="flex items-center gap-2 px-1 py-1.5">
                            <flux:avatar :name="auth()->user()->name" :initials="auth()->user()->initials()" />
                            <div class="grid flex-1">
                                <flux:heading class="truncate">
                                    {{ auth()->user()->name }}
                                </flux:heading>
                                <flux:text class="truncate">
                                    {{ auth()->user()->email }}
                                </flux:text>
                            </div>
                        </div>
                    </div>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                    {{ __('Settings') }}
                </flux:menu.item>

                <flux:menu.separator />

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle"
                        class="w-full cursor-pointer">
                        {{ __('Log Out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:header>

    {{ $slot }}

    @fluxScripts
</body>

</html>
