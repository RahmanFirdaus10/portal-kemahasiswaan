@extends('layouts.app')
@section('title', $club->name)

@section('content')
@php
    $categoryStyles = [
        'Keilmuan' => 'bg-primary-container text-on-primary-container',
        'Olahraga' => 'bg-secondary-container text-on-secondary-container',
        'Seni' => 'bg-tertiary-container text-on-tertiary-container',
        'Kerohanian' => 'bg-warning-container text-on-warning-container',
        'Sosial' => 'bg-success-container text-on-success-container',
    ];
    $badgeClass = $categoryStyles[$club->category] ?? 'bg-surface-container-low text-on-surface-variant';
@endphp

<div class="flex flex-col gap-6 lg:gap-8">
    <div>
        <a href="{{ route('clubs') }}" class="inline-flex min-h-11 items-center gap-1.5 font-label text-label-lg text-primary hover:underline">
            <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 17l-5-5m0 0l5-5m-5 5h12" />
            </svg>
            <span>Kembali ke Direktori UKM</span>
        </a>
    </div>

    <article class="grid grid-cols-1 items-center gap-6 rounded-xl border border-outline-variant bg-surface-container-lowest p-5 sm:p-8 lg:grid-cols-12 lg:gap-8">
        <div class="flex min-w-0 flex-col gap-4 lg:col-span-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="badge {{ $badgeClass }}">{{ $club->category }}</span>
            </div>
            <h1 class="break-words font-headline text-headline-md text-on-surface sm:text-headline-lg">{{ $club->name }}</h1>
            <p class="whitespace-pre-line break-words font-body text-body-lg text-on-surface-variant">{{ $club->description }}</p>
        </div>

        <div class="lg:col-span-4">
            @if ($club->logo_url)
                <img src="{{ $club->logo_url }}"
                     alt="Logo {{ $club->name }}"
                     class="mx-auto h-48 w-full rounded-lg border border-outline-variant object-cover sm:h-56">
            @else
                <div class="flex h-40 w-full flex-col items-center justify-center gap-2 rounded-lg border border-outline-variant sm:h-48 {{ $badgeClass }}">
                    <span class="font-display text-display-lg-mobile leading-none">{{ mb_strtoupper(mb_substr($club->name, 0, 2)) }}</span>
                    <span class="font-label text-label-md">{{ $club->category }}</span>
                </div>
            @endif
        </div>
    </article>

    <section class="grid grid-cols-1 items-stretch gap-4 md:grid-cols-3 lg:gap-6">
        <div class="flex min-w-0 flex-col gap-3 rounded-xl border border-outline-variant bg-surface-container-lowest p-5 sm:p-6">
            <div class="flex items-center gap-2 text-primary">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <h2 class="font-headline text-title-lg text-on-surface">Ketua</h2>
            </div>
            <p class="break-words font-body text-body-md text-on-surface-variant">{{ $club->leader ?: '-' }}</p>
        </div>

        <div class="flex min-w-0 flex-col gap-3 rounded-xl border border-outline-variant bg-surface-container-lowest p-5 sm:p-6">
            <div class="flex items-center gap-2 text-primary">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <h2 class="font-headline text-title-lg text-on-surface">Kontak</h2>
            </div>
            <p class="break-words font-body text-body-md text-on-surface-variant">{{ $club->contact ?: '-' }}</p>
        </div>

        <div class="flex min-w-0 flex-col gap-3 rounded-xl border border-outline-variant bg-surface-container-lowest p-5 sm:p-6">
            <div class="flex items-center gap-2 text-primary">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h2 class="font-headline text-title-lg text-on-surface">Jadwal rutin</h2>
            </div>
            <p class="break-words font-body text-body-md text-on-surface-variant">{{ $club->schedule ?: '-' }}</p>
        </div>
    </section>

    <section class="flex flex-col gap-4">
        <h2 class="font-headline text-headline-sm text-on-surface sm:text-headline-md">Agenda</h2>
        <div class="flex flex-col gap-3">
            @forelse ($events as $event)
                @include('partials.event-item', ['showClubLink' => false])
            @empty
                <div class="card font-body text-body-md text-on-surface-variant">Belum ada agenda.</div>
            @endforelse
        </div>
    </section>
</div>
@endsection
