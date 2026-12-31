@extends('layouts.admin')
@section('title', 'Form UKM')

@section('admin')
<form method="POST" action="{{ $club->exists ? route('admin.clubs.update', $club->id) : route('admin.clubs.store') }}" class="card max-w-2xl space-y-4">
    @csrf
    @if ($club->exists) @method('PUT') @endif
    <label class="block text-sm">Nama UKM
        <input name="name" value="{{ old('name', $club->name) }}" class="input mt-1" required>
    </label>
    <label class="block text-sm">Kategori
        <select name="category" class="input mt-1" required>
            @foreach (\App\Models\Club::CATEGORIES as $item)
                <option @selected(old('category', $club->category) === $item)>{{ $item }}</option>
            @endforeach
        </select>
    </label>
    <label class="block text-sm">Deskripsi
        <textarea name="description" rows="5" class="input mt-1" required>{{ old('description', $club->description) }}</textarea>
    </label>
    @foreach (['leader' => 'Ketua', 'contact' => 'Kontak', 'schedule' => 'Jadwal rutin', 'logo_url' => 'URL logo'] as $field => $label)
        <label class="block text-sm">{{ $label }}
            <input name="{{ $field }}" value="{{ old($field, $club->$field) }}" class="input mt-1">
        </label>
    @endforeach
    <button class="btn">Simpan</button>
</form>
@endsection
