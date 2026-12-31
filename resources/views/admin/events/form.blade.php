@extends('layouts.admin')
@section('title', 'Form Agenda')

@section('admin')
<div class="mx-auto flex w-full max-w-2xl flex-col gap-5">
    <div>
        <a href="{{ route('admin.events.index') }}" class="inline-flex min-h-9 items-center gap-1.5 font-label text-label-lg text-primary hover:underline">
            <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 17l-5-5m0 0l5-5m-5 5h12" />
            </svg>
            <span>Kembali ke Daftar Agenda</span>
        </a>
        <h1 class="mt-2 font-headline text-headline-md text-on-surface">{{ $event->exists ? 'Edit Agenda' : 'Tambah Agenda' }}</h1>
    </div>

    <form method="POST"
          action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}"
          class="flex flex-col gap-4 rounded-xl border border-outline-variant bg-surface-container-lowest p-5 sm:p-6">
        @csrf
        @if ($event->exists) @method('PUT') @endif

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface">UKM</span>
            <select name="club_id" class="input" required>
                @foreach ($clubs as $club)
                    <option value="{{ $club->id }}" @selected((int) old('club_id', $event->club_id) === $club->id)>{{ $club->name }}</option>
                @endforeach
            </select>
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface">Judul</span>
            <input name="title" value="{{ old('title', $event->title) }}" class="input" required>
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface">Lokasi</span>
            <input name="location" value="{{ old('location', $event->location) }}" class="input" required>
        </label>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Mulai</span>
                <input type="datetime-local" name="starts_at" value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\TH:i')) }}" class="input" required>
            </label>
            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Selesai (opsional)</span>
                <input type="datetime-local" name="ends_at" value="{{ old('ends_at', $event->ends_at?->format('Y-m-d\TH:i')) }}" class="input">
            </label>
        </div>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface">Deskripsi</span>
            <textarea name="description" rows="4" class="input">{{ old('description', $event->description) }}</textarea>
        </label>

        <div class="mt-2 flex flex-wrap items-center gap-3">
            <button type="submit" class="btn">{{ $event->exists ? 'Simpan Perubahan' : 'Simpan Agenda' }}</button>
            <a href="{{ route('admin.events.index') }}" class="btn-muted">Batal</a>
        </div>
    </form>
</div>
@endsection
