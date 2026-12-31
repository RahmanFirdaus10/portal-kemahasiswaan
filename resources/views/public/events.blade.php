@extends('layouts.app')
@section('title', 'Agenda Kegiatan')

@section('content')
<div class="flex flex-col gap-6 lg:gap-8">
    <section class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div class="flex flex-col gap-2">
            <h1 class="font-headline text-headline-md text-on-surface sm:text-headline-lg">Agenda Kegiatan</h1>
            <p class="max-w-prose font-body text-body-lg text-on-surface-variant">
                Jadwal kegiatan mendatang dari seluruh Unit Kegiatan Mahasiswa.
            </p>
        </div>

        <form method="GET" action="{{ route('events') }}" class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row sm:items-end">
            <label class="flex w-full flex-col gap-1 sm:w-64">
                <span class="font-label text-label-md text-on-surface">Filter berdasarkan UKM</span>
                <select name="ukm" class="input" aria-label="Pilih UKM">
                    <option value="">Semua UKM</option>
                    @foreach ($clubs as $club)
                        <option value="{{ $club->id }}" @selected($clubId === $club->id)>{{ $club->name }}</option>
                    @endforeach
                </select>
            </label>
            <button type="submit" class="btn w-full sm:w-auto">Tampilkan</button>
        </form>
    </section>

    <section class="flex flex-col gap-4">
        @forelse ($events as $event)
            @include('partials.event-item')
        @empty
            <div class="card py-12 text-center">
                <p class="font-title text-title-md text-on-surface">Belum ada agenda.</p>
                <p class="mt-1 font-body text-body-md text-on-surface-variant">Belum ada kegiatan mendatang yang sesuai filter.</p>
                @if ($clubId)
                    <a href="{{ route('events') }}" class="btn-secondary mt-4">Tampilkan Semua Agenda</a>
                @endif
            </div>
        @endforelse
    </section>

    @if ($events->hasPages())
        <div class="mt-2 overflow-x-auto">{{ $events->links() }}</div>
    @endif
</div>
@endsection
