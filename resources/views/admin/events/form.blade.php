@extends('layouts.admin')
@section('title', 'Form Agenda')

@section('admin')
<form method="POST" action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}" class="card max-w-2xl space-y-4">
    @csrf
    @if ($event->exists) @method('PUT') @endif
    <label class="block text-sm">UKM
        <select name="club_id" class="input mt-1" required>
            @foreach ($clubs as $club)
                <option value="{{ $club->id }}" @selected((int) old('club_id', $event->club_id) === $club->id)>{{ $club->name }}</option>
            @endforeach
        </select>
    </label>
    <label class="block text-sm">Judul
        <input name="title" value="{{ old('title', $event->title) }}" class="input mt-1" required>
    </label>
    <label class="block text-sm">Lokasi
        <input name="location" value="{{ old('location', $event->location) }}" class="input mt-1" required>
    </label>
    <label class="block text-sm">Mulai
        <input type="datetime-local" name="starts_at" value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\TH:i')) }}" class="input mt-1" required>
    </label>
    <label class="block text-sm">Selesai (opsional)
        <input type="datetime-local" name="ends_at" value="{{ old('ends_at', $event->ends_at?->format('Y-m-d\TH:i')) }}" class="input mt-1">
    </label>
    <label class="block text-sm">Deskripsi
        <textarea name="description" rows="4" class="input mt-1">{{ old('description', $event->description) }}</textarea>
    </label>
    <button class="btn">Simpan</button>
</form>
@endsection
