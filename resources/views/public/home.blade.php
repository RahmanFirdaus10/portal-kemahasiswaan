@extends('layouts.app')

@section('full-content')
@php
    $newsThumbnails = [
        asset('images/news_robotik.jpg'),
        asset('images/news_beasiswa.jpg'),
        asset('images/news_seni.jpg'),
    ];
@endphp

<div class="flex flex-col gap-12 pb-16 lg:gap-section lg:pb-section">
    {{-- Hero --}}
    <section class="border-b border-outline-variant bg-surface-container-lowest py-10 sm:py-14 lg:py-section">
        <div class="mx-auto grid max-w-[1280px] grid-cols-1 items-center gap-8 px-4 sm:px-6 lg:grid-cols-12 lg:gap-gutter-xl">
            <div class="flex min-w-0 flex-col gap-5 lg:col-span-6 lg:gap-6">
                <span class="inline-flex self-start rounded-full bg-primary-container px-3 py-1 font-label text-label-md text-on-primary-container">
                    {{ config('portal.name') }}
                </span>
                <h1 class="text-balance font-display text-display-lg-mobile text-on-surface lg:text-display-lg">
                    Temukan UKM yang cocok untukmu
                </h1>
                <p class="max-w-prose text-pretty font-body text-body-lg text-on-surface-variant">
                    Direktori unit kegiatan mahasiswa dan agenda kegiatan kampus dalam satu portal terpadu.
                </p>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('clubs') }}" class="btn w-full sm:w-auto">
                        <span>Lihat Direktori</span>
                        <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                    <a href="{{ route('events') }}" class="btn-secondary w-full sm:w-auto">
                        Lihat Agenda
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="overflow-hidden rounded-xl border border-outline-variant bg-surface-container-low">
                    <img src="{{ asset('images/hero_campus.jpg') }}"
                         alt="Suasana kampus {{ config('portal.name') }}"
                         class="h-52 w-full object-cover sm:h-72 lg:h-[380px]">
                </div>
            </div>
        </div>
    </section>

    {{-- Sambutan --}}
    <section class="mx-auto w-full max-w-[1280px] px-4 sm:px-6">
        <div class="grid grid-cols-1 items-center gap-6 rounded-xl border border-outline-variant bg-surface-container-lowest p-5 sm:p-8 lg:grid-cols-12 lg:gap-8">
            <div class="flex items-center gap-4 lg:col-span-3 lg:block">
                <img src="{{ asset('images/sambutan_wadir.jpg') }}"
                     alt="Sambutan {{ config('portal.name') }}"
                     class="h-16 w-16 shrink-0 rounded-lg border border-outline-variant object-cover lg:aspect-square lg:h-auto lg:w-full">
                <div class="lg:hidden">
                    <span class="font-label text-label-sm text-primary">Sambutan</span>
                    <h2 class="font-headline text-title-md text-on-surface">{{ config('portal.name') }}</h2>
                </div>
            </div>
            <div class="flex min-w-0 flex-col gap-3 lg:col-span-9">
                <span class="hidden font-label text-label-md text-primary lg:inline">Sambutan</span>
                <h2 class="hidden font-headline text-headline-md text-on-surface lg:block">Selamat Datang di {{ config('portal.name') }}</h2>
                <p class="text-pretty font-body text-body-lg text-on-surface-variant">{{ config('portal.welcome') }}</p>
            </div>
        </div>
    </section>

    {{-- Berita & Pengumuman --}}
    <section class="mx-auto grid w-full max-w-[1280px] grid-cols-1 gap-8 px-4 sm:px-6 lg:grid-cols-12 lg:gap-gutter-xl">
        <div class="flex min-w-0 flex-col gap-5 lg:col-span-8">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-headline text-headline-sm text-on-surface sm:text-headline-md">Berita</h2>
            </div>

            <div class="grid grid-cols-1 items-stretch gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($news as $post)
                    <a href="{{ route('posts.show', $post) }}"
                       class="group flex h-full min-w-0 flex-col overflow-hidden rounded-xl border border-outline-variant bg-surface-container-lowest transition-colors duration-150 hover:border-primary/50">
                        <img src="{{ $newsThumbnails[$loop->index % count($newsThumbnails)] }}"
                             alt="{{ $post->title }}"
                             class="h-40 w-full object-cover">
                        <div class="flex flex-1 flex-col gap-2 p-4">
                            <span class="font-label text-label-sm text-primary">{{ $post->published_at->translatedFormat('d F Y') }}</span>
                            <h3 class="break-words font-headline text-title-md text-on-surface group-hover:text-primary">{{ $post->title }}</h3>
                            <p class="break-words font-body text-body-md text-on-surface-variant">{{ Str::limit($post->body, 90) }}</p>
                        </div>
                    </a>
                @empty
                    <div class="card col-span-full text-center font-body text-body-md text-on-surface-variant">
                        Belum ada berita.
                    </div>
                @endforelse
            </div>
        </div>

        <aside class="flex min-w-0 flex-col gap-5 lg:col-span-4">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-headline text-headline-sm text-on-surface sm:text-headline-md">Pengumuman</h2>
                <svg class="h-5 w-5 shrink-0 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                </svg>
            </div>

            <ul class="divide-y divide-outline-variant rounded-xl border border-outline-variant bg-surface-container-lowest">
                @forelse ($announcements as $post)
                    <li>
                        <a href="{{ route('posts.show', $post) }}" class="flex flex-col gap-1.5 p-4 transition-colors duration-150 hover:bg-surface-container-low/60">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="inline-flex rounded-full bg-tertiary-container px-2.5 py-0.5 font-label text-label-sm text-on-tertiary-container">Pengumuman</span>
                                <span class="font-label text-label-sm text-on-surface-variant">{{ $post->published_at->translatedFormat('d M Y') }}</span>
                            </div>
                            <h3 class="break-words font-title text-title-md text-on-surface">{{ $post->title }}</h3>
                            <p class="break-words font-body text-body-md text-on-surface-variant">{{ Str::limit($post->body, 85) }}</p>
                        </a>
                    </li>
                @empty
                    <li class="p-4 font-body text-body-md text-on-surface-variant">Belum ada pengumuman.</li>
                @endforelse
            </ul>
        </aside>
    </section>

    {{-- Unit Kegiatan Mahasiswa --}}
    <section class="mx-auto flex w-full max-w-[1280px] flex-col gap-5 px-4 sm:px-6">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="font-headline text-headline-sm text-on-surface sm:text-headline-md">Unit Kegiatan Mahasiswa</h2>
                <p class="mt-1 font-body text-body-md text-on-surface-variant">Kenali komunitas mahasiswa sesuai minat dan bakatmu.</p>
            </div>
            <a href="{{ route('clubs') }}" class="font-label text-label-lg text-primary hover:underline">Lihat Semua UKM</a>
        </div>

        <div class="grid grid-cols-1 items-stretch gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($clubs as $club)
                @include('partials.club-card')
            @empty
                <div class="card col-span-full text-center font-body text-body-md text-on-surface-variant">
                    Belum ada data UKM.
                </div>
            @endforelse
        </div>
    </section>

    {{-- Agenda Terdekat --}}
    <section class="mx-auto flex w-full max-w-[1280px] flex-col gap-5 px-4 sm:px-6">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <h2 class="font-headline text-headline-sm text-on-surface sm:text-headline-md">Agenda Terdekat</h2>
            <a href="{{ route('events') }}" class="font-label text-label-lg text-primary hover:underline">Semua Agenda</a>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            @forelse ($events as $event)
                @include('partials.event-item')
            @empty
                <div class="card col-span-full text-center font-body text-body-md text-on-surface-variant">
                    Belum ada agenda.
                </div>
            @endforelse
        </div>
    </section>

    {{-- Visi, Misi & Program Studi --}}
    <section class="mx-auto grid w-full max-w-[1280px] grid-cols-1 gap-6 px-4 sm:px-6 lg:grid-cols-12 lg:gap-gutter-xl">
        <div class="flex min-w-0 flex-col gap-4 rounded-xl border border-outline-variant bg-surface-container-lowest p-5 sm:p-8 lg:col-span-5">
            <h2 class="font-headline text-headline-sm text-on-surface sm:text-headline-md">Visi &amp; Misi</h2>
            <div class="flex flex-col gap-1.5">
                <h3 class="font-title text-title-md text-primary">Visi</h3>
                <p class="font-body text-body-md text-on-surface-variant">{{ config('portal.vision') }}</p>
            </div>
            <div class="flex flex-col gap-1.5">
                <h3 class="font-title text-title-md text-primary">Misi</h3>
                <ol class="flex list-decimal flex-col gap-1.5 pl-5 font-body text-body-md text-on-surface-variant">
                    @foreach (config('portal.missions') as $mission)
                        <li>{{ $mission }}</li>
                    @endforeach
                </ol>
            </div>
        </div>

        <div class="flex min-w-0 flex-col gap-4 rounded-xl border border-outline-variant bg-surface-container-lowest p-5 sm:p-8 lg:col-span-7">
            <h2 class="font-headline text-headline-sm text-on-surface sm:text-headline-md">Program Studi</h2>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                @foreach (config('portal.programs') as $item)
                    <div class="flex items-center gap-3 rounded-md bg-surface-container-low p-4">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-primary-container text-on-primary-container" aria-hidden="true">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </span>
                        <span class="min-w-0 break-words font-title text-title-md text-on-surface">{{ $item }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Fasilitas --}}
    <section class="mx-auto flex w-full max-w-[1280px] flex-col gap-5 px-4 sm:px-6">
        <h2 class="font-headline text-headline-sm text-on-surface sm:text-headline-md">Fasilitas</h2>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (config('portal.facilities') as $item)
                <div class="flex items-center gap-3 rounded-xl border border-outline-variant bg-surface-container-lowest p-5">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary-container/60 text-primary" aria-hidden="true">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </span>
                    <span class="min-w-0 break-words font-title text-title-md text-on-surface">{{ $item }}</span>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
