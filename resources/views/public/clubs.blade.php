@extends('layouts.app')
@section('title', 'Direktori UKM')

@section('content')
<div class="flex flex-col gap-6 lg:gap-8">
    <section class="flex flex-col gap-2">
        <h1 class="font-headline text-headline-md text-on-surface sm:text-headline-lg">Direktori Unit Kegiatan Mahasiswa</h1>
        <p class="max-w-prose font-body text-body-lg text-on-surface-variant">
            Temukan komunitas mahasiswa sesuai minat, bakat, dan bidang keilmuan Anda.
        </p>
    </section>

    <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-4 sm:p-5">
        <form method="GET" action="{{ route('clubs') }}" class="flex flex-col gap-4">
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-[1fr_200px_auto]">
                <div class="relative flex items-center">
                    <svg class="pointer-events-none absolute left-3.5 h-5 w-5 text-on-surface-variant" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="search"
                           name="q"
                           value="{{ $search }}"
                           placeholder="Cari nama UKM..."
                           aria-label="Cari nama UKM"
                           class="input bg-surface pl-10">
                </div>

                <select name="kategori" class="input" aria-label="Kategori">
                    <option value="">Semua kategori</option>
                    @foreach (\App\Models\Club::CATEGORIES as $item)
                        <option value="{{ $item }}" @selected($category === $item)>{{ $item }}</option>
                    @endforeach
                </select>

                <button type="submit" class="btn w-full sm:w-auto">Cari</button>
            </div>

            <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter cepat kategori UKM">
                <a href="{{ route('clubs', array_filter(['q' => $search])) }}"
                   class="inline-flex min-h-9 items-center rounded-full px-4 py-1.5 font-label text-label-md transition-colors duration-150 {{ $category === '' ? 'bg-primary text-on-primary' : 'border border-outline-variant bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
                    Semua
                </a>
                @foreach (\App\Models\Club::CATEGORIES as $item)
                    <a href="{{ route('clubs', array_filter(['q' => $search, 'kategori' => $item])) }}"
                       class="inline-flex min-h-9 items-center rounded-full px-4 py-1.5 font-label text-label-md transition-colors duration-150 {{ $category === $item ? 'bg-primary text-on-primary' : 'border border-outline-variant bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
                        {{ $item }}
                    </a>
                @endforeach
            </div>
        </form>
    </section>

    <section class="grid grid-cols-1 items-stretch gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
        @forelse ($clubs as $club)
            @include('partials.club-card')
        @empty
            <div class="card col-span-full py-12 text-center">
                <p class="font-title text-title-md text-on-surface">UKM tidak ditemukan.</p>
                <p class="mt-1 font-body text-body-md text-on-surface-variant">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                <a href="{{ route('clubs') }}" class="btn-secondary mt-4">Reset Pencarian</a>
            </div>
        @endforelse
    </section>

    @if ($clubs->hasPages())
        <div class="mt-2 overflow-x-auto">{{ $clubs->links() }}</div>
    @endif
</div>
@endsection
