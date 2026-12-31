@extends('layouts.app')
@section('title', $post->title)

@section('content')
@php
    $typeBadge = $post->type === 'pengumuman'
        ? 'bg-tertiary-container text-on-tertiary-container'
        : 'bg-primary-container text-on-primary-container';
@endphp

<div class="mx-auto flex max-w-3xl flex-col gap-6">
    <div>
        <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center gap-1.5 font-label text-label-lg text-primary hover:underline">
            <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 17l-5-5m0 0l5-5m-5 5h12" />
            </svg>
            <span>Kembali ke Beranda</span>
        </a>
    </div>

    <article class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 sm:p-8">
        <div class="flex flex-wrap items-center gap-3">
            <span class="badge capitalize {{ $typeBadge }}">{{ $post->type }}</span>
            <span class="font-label text-label-md text-on-surface-variant">{{ $post->published_at->translatedFormat('d F Y') }}</span>
        </div>
        <h1 class="mt-3 break-words font-headline text-headline-md text-on-surface sm:text-headline-lg">{{ $post->title }}</h1>
        <div class="mt-5 whitespace-pre-line break-words border-t border-outline-variant pt-5 font-body text-body-lg leading-relaxed text-on-surface-variant">{{ $post->body }}</div>
    </article>
</div>
@endsection
