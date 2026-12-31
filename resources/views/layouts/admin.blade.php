@extends('layouts.app')

@section('content')
<nav class="mb-6 flex flex-wrap items-center gap-4 text-sm font-semibold">
    <a href="{{ route('admin.clubs.index') }}">UKM</a>
    <a href="{{ route('admin.events.index') }}">Agenda</a>
    <a href="{{ route('admin.posts.index') }}">Berita &amp; Pengumuman</a>
    <form method="POST" action="{{ route('logout') }}" class="ml-auto">
        @csrf
        <button class="text-red-600">Logout</button>
    </form>
</nav>
@if (session('status'))
    <p class="mb-4 rounded-lg bg-green-100 p-3 text-sm text-green-800">{{ session('status') }}</p>
@endif
@if ($errors->any())
    <ul class="mb-4 rounded-lg bg-red-100 p-3 text-sm text-red-800">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif
@yield('admin')
@endsection
