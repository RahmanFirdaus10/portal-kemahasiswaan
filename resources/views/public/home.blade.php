@extends('layouts.app')

@section('content')
<div class="space-y-12">
    <section class="rounded-2xl bg-blue-800 px-6 py-14 text-white">
        <h1 class="text-3xl font-bold md:text-5xl">Temukan UKM yang cocok untukmu</h1>
        <p class="mt-3 max-w-xl text-blue-100">Direktori unit kegiatan mahasiswa dan agenda kegiatan kampus.</p>
        <a href="{{ route('clubs') }}" class="mt-6 inline-block rounded-lg bg-white px-5 py-2 font-semibold text-blue-800">Lihat Direktori</a>
    </section>

    <section class="card">
        <h2 class="text-2xl font-bold">Sambutan</h2>
        <p class="mt-2">{{ config('portal.welcome') }}</p>
    </section>

    <section>
        <h2 class="mb-4 text-2xl font-bold">Berita</h2>
        <div class="grid gap-4 md:grid-cols-3">
            @forelse ($news as $post)
                <a href="{{ route('posts.show', $post) }}" class="card">
                    <p class="text-xs text-slate-500">{{ $post->published_at->translatedFormat('d F Y') }}</p>
                    <h3 class="font-bold">{{ $post->title }}</h3>
                    <p class="mt-2 text-sm">{{ Str::limit($post->body, 90) }}</p>
                </a>
            @empty
                <p>Belum ada berita.</p>
            @endforelse
        </div>
    </section>

    <section>
        <h2 class="mb-4 text-2xl font-bold">Pengumuman</h2>
        <ul class="card divide-y">
            @forelse ($announcements as $post)
                <li class="py-2"><a href="{{ route('posts.show', $post) }}" class="hover:underline">{{ $post->title }}</a></li>
            @empty
                <li>Belum ada pengumuman.</li>
            @endforelse
        </ul>
    </section>

    <section>
        <h2 class="mb-4 text-2xl font-bold">Unit Kegiatan Mahasiswa</h2>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($clubs as $club)
                @include('partials.club-card')
            @endforeach
        </div>
    </section>

    <section>
        <h2 class="mb-4 text-2xl font-bold">Agenda Terdekat</h2>
        <div class="grid gap-4 md:grid-cols-2">
            @forelse ($events as $event)
                @include('partials.event-item')
            @empty
                <p>Belum ada agenda.</p>
            @endforelse
        </div>
    </section>

    <section class="grid gap-4 md:grid-cols-2">
        <div class="card">
            <h2 class="text-2xl font-bold">Visi</h2>
            <p class="mt-2">{{ config('portal.vision') }}</p>
        </div>
        <div class="card">
            <h2 class="text-2xl font-bold">Misi</h2>
            <ol class="mt-2 list-decimal pl-5">
                @foreach (config('portal.missions') as $mission)
                    <li>{{ $mission }}</li>
                @endforeach
            </ol>
        </div>
    </section>

    @foreach (['Program Studi' => config('portal.programs'), 'Fasilitas' => config('portal.facilities')] as $heading => $items)
        <section>
            <h2 class="mb-4 text-2xl font-bold">{{ $heading }}</h2>
            <div class="grid grid-cols-2 gap-3 md:grid-cols-3">
                @foreach ($items as $item)
                    <div class="card text-center text-sm font-semibold">{{ $item }}</div>
                @endforeach
            </div>
        </section>
    @endforeach
</div>
@endsection
