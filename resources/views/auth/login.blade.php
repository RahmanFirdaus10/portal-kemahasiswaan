@extends('layouts.app')
@section('title', 'Login Admin')

@section('standalone')
<div class="flex min-h-screen flex-col justify-between p-4 sm:p-8">
    <header class="mx-auto flex w-full max-w-[1280px] items-center justify-between gap-3">
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2.5">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-primary text-on-primary">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                </svg>
            </span>
            <span class="truncate font-headline text-title-md text-on-surface">{{ config('portal.name') }}</span>
        </a>
        <a href="{{ route('home') }}" class="inline-flex shrink-0 items-center gap-1.5 font-label text-label-md text-primary hover:underline sm:text-label-lg">
            <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 17l-5-5m0 0l5-5m-5 5h12" />
            </svg>
            <span class="hidden sm:inline">Kembali ke Beranda</span>
            <span class="sm:hidden">Beranda</span>
        </a>
    </header>

    <main class="flex flex-1 items-center justify-center py-8 sm:py-12">
        <div class="w-full max-w-md rounded-xl border border-outline-variant bg-surface-container-lowest p-6 sm:p-8">
            <div class="mb-6 flex flex-col items-center gap-2 text-center">
                <div class="mb-1 flex h-12 w-12 items-center justify-center rounded-lg bg-primary-container text-on-primary-container">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <h1 class="font-headline text-headline-md text-on-surface">Login Admin</h1>
                <p class="font-body text-body-md text-on-surface-variant">
                    Masuk untuk mengelola data UKM, agenda kegiatan, dan informasi kampus.
                </p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-4">
                @csrf

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Email Admin</span>
                    <div class="relative flex items-center">
                        <svg class="pointer-events-none absolute left-3.5 h-5 w-5 text-on-surface-variant" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="email@kampus.ac.id"
                               class="input pl-10"
                               required
                               autofocus>
                    </div>
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Password</span>
                    <div class="relative flex items-center">
                        <svg class="pointer-events-none absolute left-3.5 h-5 w-5 text-on-surface-variant" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <input type="password"
                               name="password"
                               placeholder="Masukkan password"
                               class="input pl-10"
                               required>
                    </div>
                </label>

                @error('email')
                    <p class="rounded-md bg-error-container px-3 py-2 font-body text-body-md text-on-error-container">{{ $message }}</p>
                @enderror

                <button type="submit" class="btn mt-1 w-full">Masuk ke Dashboard</button>
            </form>
        </div>
    </main>

    <footer class="text-center">
        <span class="font-label text-label-md text-on-surface-variant">&copy; {{ date('Y') }} {{ config('portal.name') }}</span>
    </footer>
</div>
@endsection
