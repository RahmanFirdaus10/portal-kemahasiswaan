<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('portal.name'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&family=Mulish:wght@600;700;800&family=Spline+Sans+Mono:wght@500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-clip bg-surface font-body text-on-surface antialiased">
    @hasSection('standalone')
        @yield('standalone')
    @else
        <div class="flex min-h-screen flex-col">
            <header class="sticky top-0 z-30 border-b border-outline-variant bg-surface-container-lowest" x-data="{ open: false }">
                <div class="mx-auto flex h-16 max-w-[1280px] items-center justify-between gap-4 px-4 sm:px-6">
                    <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2.5">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-primary text-on-primary">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                            </svg>
                        </span>
                        <span class="truncate font-headline text-title-md leading-tight text-on-surface">{{ config('portal.name') }}</span>
                    </a>

                    <nav class="hidden items-center gap-6 md:flex" aria-label="Navigasi utama">
                        <a href="{{ route('home') }}"
                           class="py-1 font-label text-label-lg transition-colors duration-150 {{ request()->routeIs('home') ? 'border-b-2 border-primary text-primary' : 'text-on-surface-variant hover:text-primary' }}">
                            Beranda
                        </a>
                        <a href="{{ route('clubs') }}"
                           class="py-1 font-label text-label-lg transition-colors duration-150 {{ request()->routeIs('clubs*') ? 'border-b-2 border-primary text-primary' : 'text-on-surface-variant hover:text-primary' }}">
                            Direktori UKM
                        </a>
                        <a href="{{ route('events') }}"
                           class="py-1 font-label text-label-lg transition-colors duration-150 {{ request()->routeIs('events*') ? 'border-b-2 border-primary text-primary' : 'text-on-surface-variant hover:text-primary' }}">
                            Agenda
                        </a>
                    </nav>

                    <div class="flex shrink-0 items-center gap-2">
                        @auth
                            <a href="{{ route('admin.clubs.index') }}" class="btn-secondary hidden whitespace-nowrap md:inline-flex">
                                <svg class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                                <span>Panel Admin</span>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn-secondary hidden whitespace-nowrap md:inline-flex">
                                <svg class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                                <span>Login Admin</span>
                            </a>
                        @endauth

                        <button type="button"
                                class="inline-flex h-11 w-11 items-center justify-center rounded-md border border-outline-variant bg-surface-container-low text-on-surface md:hidden"
                                aria-label="Buka menu navigasi"
                                :aria-expanded="open"
                                @click="open = !open">
                            <svg x-show="!open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                            <svg x-show="open" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <nav x-show="open"
                     x-cloak
                     class="flex flex-col gap-1 border-t border-outline-variant bg-surface-container-lowest px-4 py-3 md:hidden"
                     aria-label="Navigasi mobile">
                    <a href="{{ route('home') }}"
                       class="flex min-h-11 items-center rounded-md px-3 font-label text-label-lg {{ request()->routeIs('home') ? 'bg-primary-container/50 text-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
                        Beranda
                    </a>
                    <a href="{{ route('clubs') }}"
                       class="flex min-h-11 items-center rounded-md px-3 font-label text-label-lg {{ request()->routeIs('clubs*') ? 'bg-primary-container/50 text-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
                        Direktori UKM
                    </a>
                    <a href="{{ route('events') }}"
                       class="flex min-h-11 items-center rounded-md px-3 font-label text-label-lg {{ request()->routeIs('events*') ? 'bg-primary-container/50 text-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
                        Agenda
                    </a>
                    <div class="mt-1 border-t border-outline-variant pt-2">
                        @auth
                            <a href="{{ route('admin.clubs.index') }}" class="flex min-h-11 items-center rounded-md px-3 font-label text-label-lg text-primary hover:bg-primary-container/40">
                                Panel Admin
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="flex min-h-11 items-center rounded-md px-3 font-label text-label-lg text-primary hover:bg-primary-container/40">
                                Login Admin
                            </a>
                        @endauth
                    </div>
                </nav>
            </header>

            <main class="flex-1">
                @hasSection('full-content')
                    @yield('full-content')
                @else
                    <div class="mx-auto w-full max-w-[1280px] px-4 py-8 sm:px-6 lg:py-12">
                        @yield('content')
                    </div>
                @endif
            </main>

            <footer class="border-t border-outline-variant bg-surface-container-lowest py-8">
                <div class="mx-auto grid max-w-[1280px] grid-cols-1 items-start gap-6 px-4 sm:px-6 md:grid-cols-12">
                    <div class="flex flex-col gap-1 md:col-span-5">
                        <span class="font-headline text-title-lg text-on-surface">{{ config('portal.name') }}</span>
                        <p class="font-body text-body-md text-on-surface-variant">{{ config('portal.welcome') }}</p>
                    </div>
                    <div class="flex flex-col gap-2 md:col-span-4">
                        <span class="font-label text-label-md text-on-surface">Tautan Cepat</span>
                        <div class="flex flex-wrap gap-x-5 gap-y-2 font-body text-body-md text-on-surface-variant">
                            <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a>
                            <a href="{{ route('clubs') }}" class="hover:text-primary">Direktori UKM</a>
                            <a href="{{ route('events') }}" class="hover:text-primary">Agenda</a>
                            @auth
                                <a href="{{ route('admin.clubs.index') }}" class="hover:text-primary">Admin</a>
                            @else
                                <a href="{{ route('login') }}" class="hover:text-primary">Login Admin</a>
                            @endauth
                        </div>
                    </div>
                    <div class="md:col-span-3 md:text-right">
                        <span class="font-label text-label-md text-on-surface-variant">&copy; {{ date('Y') }} {{ config('portal.name') }}</span>
                    </div>
                </div>
            </footer>
        </div>
    @endif
</body>
</html>
