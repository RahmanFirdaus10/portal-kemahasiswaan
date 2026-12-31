@extends('layouts.app')
@section('title', 'Agenda Kegiatan')

@section('content')
<h1 class="mb-4 text-3xl font-bold">Agenda Kegiatan</h1>
<form method="GET" class="mb-6 flex flex-col gap-3 sm:flex-row">
    <select name="ukm" class="input sm:max-w-xs" aria-label="Pilih UKM">
        <option value="">Semua UKM</option>
        @foreach ($clubs as $club)
            <option value="{{ $club->id }}" @selected($clubId === $club->id)>{{ $club->name }}</option>
        @endforeach
    </select>
    <button class="btn">Tampilkan</button>
</form>
<div class="space-y-3">
    @forelse ($events as $event)
        @include('partials.event-item')
    @empty
        <p>Belum ada agenda.</p>
    @endforelse
</div>
<div class="mt-6">{{ $events->links() }}</div>
@endsection
