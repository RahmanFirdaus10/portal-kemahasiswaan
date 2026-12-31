@extends('layouts.app')
@section('title', 'Direktori UKM')

@section('content')
<h1 class="mb-4 text-3xl font-bold">Direktori UKM</h1>
<form method="GET" class="mb-6 grid gap-3 sm:grid-cols-[1fr_200px_auto]">
    <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama UKM" aria-label="Cari nama UKM" class="input">
    <select name="kategori" class="input" aria-label="Kategori">
        <option value="">Semua kategori</option>
        @foreach (\App\Models\Club::CATEGORIES as $item)
            <option value="{{ $item }}" @selected($category === $item)>{{ $item }}</option>
        @endforeach
    </select>
    <button class="btn">Cari</button>
</form>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($clubs as $club)
        @include('partials.club-card')
    @empty
        <p>UKM tidak ditemukan.</p>
    @endforelse
</div>
<div class="mt-6">{{ $clubs->links() }}</div>
@endsection
