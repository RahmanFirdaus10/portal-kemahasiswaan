@extends('layouts.app')
@section('title', $post->title)

@section('content')
<article class="card mx-auto max-w-3xl">
    <p class="text-xs uppercase text-slate-500">{{ $post->type }} &middot; {{ $post->published_at->translatedFormat('d F Y') }}</p>
    <h1 class="mt-1 text-3xl font-bold">{{ $post->title }}</h1>
    <p class="mt-4 whitespace-pre-line">{{ $post->body }}</p>
</article>
@endsection
