@extends('layouts.app')
@section('title', $club->name)

@section('content')
<article class="card">
    <span class="text-xs font-semibold uppercase text-blue-700">{{ $club->category }}</span>
    <h1 class="text-3xl font-bold">{{ $club->name }}</h1>
    <p class="mt-3 whitespace-pre-line">{{ $club->description }}</p>
    <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-3">
        @foreach (['Ketua' => $club->leader, 'Kontak' => $club->contact, 'Jadwal rutin' => $club->schedule] as $label => $value)
            <div>
                <dt class="font-semibold">{{ $label }}</dt>
                <dd>{{ $value ?: '-' }}</dd>
            </div>
        @endforeach
    </dl>
</article>
<h2 class="mb-4 mt-8 text-2xl font-bold">Agenda</h2>
<div class="space-y-3">
    @forelse ($events as $event)
        @include('partials.event-item')
    @empty
        <p>Belum ada agenda.</p>
    @endforelse
</div>
@endsection
