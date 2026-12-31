@extends('layouts.app')

@section('standalone')
<div class="flex min-h-screen flex-col bg-surface">
    <header class="sticky top-0 z-30 border-b border-outline-variant bg-surface-container-lowest">
        <div class="mx-auto flex h-16 max-w-[1280px] items-center justify-between gap-3 px-4 sm:px-6">
            <a href="{{ route('admin.clubs.index') }}" class="flex min-w-0 items-center gap-2.5">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-primary text-on-primary">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <span class="block truncate font-headline text-title-md leading-tight text-on-surface">Panel Admin</span>
                    <span class="hidden font-label text-label-sm text-on-surface-variant sm:block">{{ config('portal.name') }}</span>
                </div>
            </a>

            <div class="flex shrink-0 items-center gap-3">
                @auth
                    <span class="hidden max-w-[200px] truncate font-body text-body-md text-on-surface-variant md:inline">
                        {{ auth()->user()->name }}
                    </span>
                @endauth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-muted whitespace-nowrap">
                        <svg class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>

        <nav class="border-t border-outline-variant bg-surface-container-lowest" aria-label="Menu admin">
            <div class="mx-auto flex max-w-[1280px] flex-wrap items-center justify-between gap-2 px-4 py-2 sm:px-6">
                <div class="flex flex-wrap items-center gap-1 sm:gap-2">
                    <a href="{{ route('admin.clubs.index') }}"
                       class="inline-flex min-h-9 items-center rounded-md px-3 py-1.5 font-label text-label-md transition-colors duration-150 sm:text-label-lg {{ request()->routeIs('admin.clubs.*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                        UKM
                    </a>
                    <a href="{{ route('admin.events.index') }}"
                       class="inline-flex min-h-9 items-center rounded-md px-3 py-1.5 font-label text-label-md transition-colors duration-150 sm:text-label-lg {{ request()->routeIs('admin.events.*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                        Agenda
                    </a>
                    <a href="{{ route('admin.posts.index') }}"
                       class="inline-flex min-h-9 items-center rounded-md px-3 py-1.5 font-label text-label-md transition-colors duration-150 sm:text-label-lg {{ request()->routeIs('admin.posts.*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                        Berita &amp; Pengumuman
                    </a>
                </div>
                <a href="{{ route('home') }}" class="inline-flex min-h-9 items-center gap-1 font-label text-label-md text-primary hover:underline">
                    <span>Lihat Portal</span>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                </a>
            </div>
        </nav>
    </header>

    <main class="mx-auto flex w-full max-w-[1280px] flex-1 flex-col gap-6 px-4 py-6 sm:px-6 lg:py-10">
        @if (session('status'))
            <div role="status" class="rounded-lg border border-success/20 bg-success-container px-4 py-3 font-body text-body-md text-on-success-container">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="rounded-lg border border-error/20 bg-error-container px-4 py-3 font-body text-body-md text-on-error-container">
                <p class="font-label text-label-md">Periksa kembali isian form:</p>
                <ul class="mt-1 list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('admin')
    </main>

    <footer class="border-t border-outline-variant bg-surface-container-lowest py-5 text-center">
        <span class="font-label text-label-sm text-on-surface-variant">&copy; {{ date('Y') }} {{ config('portal.name') }}</span>
    </footer>
</div>
@endsection
