@extends('layouts.admin')
@section('title', 'Form UKM')

@section('admin')
<div class="mx-auto flex w-full max-w-2xl flex-col gap-5">
    <div>
        <a href="{{ route('admin.clubs.index') }}" class="inline-flex min-h-9 items-center gap-1.5 font-label text-label-lg text-primary hover:underline">
            <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 17l-5-5m0 0l5-5m-5 5h12" />
            </svg>
            <span>Kembali ke Daftar UKM</span>
        </a>
        <h1 class="mt-2 font-headline text-headline-md text-on-surface">{{ $club->exists ? 'Edit UKM' : 'Tambah UKM' }}</h1>
    </div>

    <form method="POST"
          action="{{ $club->exists ? route('admin.clubs.update', $club->id) : route('admin.clubs.store') }}"
          class="flex flex-col gap-4 rounded-xl border border-outline-variant bg-surface-container-lowest p-5 sm:p-6">
        @csrf
        @if ($club->exists) @method('PUT') @endif

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface">Nama UKM</span>
            <input name="name" value="{{ old('name', $club->name) }}" class="input" required>
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface">Kategori</span>
            <select name="category" class="input" required>
                @foreach (\App\Models\Club::CATEGORIES as $item)
                    <option value="{{ $item }}" @selected(old('category', $club->category) === $item)>{{ $item }}</option>
                @endforeach
            </select>
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface">Deskripsi</span>
            <textarea name="description" rows="5" class="input" required>{{ old('description', $club->description) }}</textarea>
        </label>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Ketua</span>
                <input name="leader" value="{{ old('leader', $club->leader) }}" class="input">
            </label>
            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Kontak</span>
                <input name="contact" value="{{ old('contact', $club->contact) }}" class="input">
            </label>
        </div>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface">Jadwal rutin</span>
            <input name="schedule" value="{{ old('schedule', $club->schedule) }}" class="input">
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface">URL logo</span>
            <input name="logo_url" value="{{ old('logo_url', $club->logo_url) }}" placeholder="https://..." class="input">
        </label>

        <div class="mt-2 flex flex-wrap items-center gap-3">
            <button type="submit" class="btn">{{ $club->exists ? 'Simpan Perubahan' : 'Simpan Data UKM' }}</button>
            <a href="{{ route('admin.clubs.index') }}" class="btn-muted">Batal</a>
        </div>
    </form>
</div>
@endsection
