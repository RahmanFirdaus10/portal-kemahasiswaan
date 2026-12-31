@extends('layouts.admin')
@section('title', 'Form Tulisan')

@section('admin')
<form method="POST" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" class="card max-w-2xl space-y-4">
    @csrf
    @if ($post->exists) @method('PUT') @endif
    <label class="block text-sm">Jenis
        <select name="type" class="input mt-1">
            @foreach (\App\Models\Post::TYPES as $type)
                <option @selected(old('type', $post->type) === $type)>{{ $type }}</option>
            @endforeach
        </select>
    </label>
    <label class="block text-sm">Judul
        <input name="title" value="{{ old('title', $post->title) }}" class="input mt-1" required>
    </label>
    <label class="block text-sm">Tanggal terbit
        <input type="date" name="published_at" value="{{ old('published_at', $post->published_at?->format('Y-m-d')) }}" class="input mt-1" required>
    </label>
    <label class="block text-sm">Isi
        <textarea name="body" rows="8" class="input mt-1" required>{{ old('body', $post->body) }}</textarea>
    </label>
    <button class="btn">Simpan</button>
</form>
@endsection
