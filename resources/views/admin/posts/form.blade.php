@extends('layouts.admin')
@section('title', 'Form Tulisan')

@section('admin')
<div class="mx-auto flex w-full max-w-2xl flex-col gap-5">
    <div>
        <a href="{{ route('admin.posts.index') }}" class="inline-flex min-h-9 items-center gap-1.5 font-label text-label-lg text-primary hover:underline">
            <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 17l-5-5m0 0l5-5m-5 5h12" />
            </svg>
            <span>Kembali ke Berita &amp; Pengumuman</span>
        </a>
        <h1 class="mt-2 font-headline text-headline-md text-on-surface">{{ $post->exists ? 'Edit Tulisan' : 'Tambah Tulisan' }}</h1>
    </div>

    <form method="POST"
          action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
          class="flex flex-col gap-4 rounded-xl border border-outline-variant bg-surface-container-lowest p-5 sm:p-6">
        @csrf
        @if ($post->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Jenis</span>
                <select name="type" class="input">
                    @foreach (\App\Models\Post::TYPES as $type)
                        <option value="{{ $type }}" class="capitalize" @selected(old('type', $post->type) === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </label>
            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Tanggal terbit</span>
                <input type="date" name="published_at" value="{{ old('published_at', $post->published_at?->format('Y-m-d')) }}" class="input" required>
            </label>
        </div>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface">Judul</span>
            <input name="title" value="{{ old('title', $post->title) }}" class="input" required>
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface">Isi</span>
            <textarea name="body" rows="8" class="input" required>{{ old('body', $post->body) }}</textarea>
        </label>

        <div class="mt-2 flex flex-wrap items-center gap-3">
            <button type="submit" class="btn">{{ $post->exists ? 'Simpan Perubahan' : 'Simpan Tulisan' }}</button>
            <a href="{{ route('admin.posts.index') }}" class="btn-muted">Batal</a>
        </div>
    </form>
</div>
@endsection
