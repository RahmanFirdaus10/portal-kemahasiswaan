<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('portal.name'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <header class="bg-white shadow-sm" x-data="{ open: false }">
        <nav class="mx-auto flex max-w-6xl flex-wrap items-center justify-between px-4 py-4">
            <a href="{{ route('home') }}" class="font-bold text-blue-800">{{ config('portal.name') }}</a>
            <button type="button" class="rounded border px-3 py-1 text-sm md:hidden" @click="open = !open" :aria-expanded="open">Menu</button>
            <div class="hidden w-full flex-col gap-3 pt-3 text-sm md:flex md:w-auto md:flex-row md:pt-0"
                 :class="{ '!flex': open }">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('clubs') }}">Direktori UKM</a>
                <a href="{{ route('events') }}">Agenda</a>
                @auth
                    <a href="{{ route('admin.clubs.index') }}">Admin</a>
                @else
                    <a href="{{ route('login') }}">Login Admin</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8">@yield('content')</main>

    <footer class="bg-slate-900 py-8 text-center text-sm text-slate-300">
        &copy; {{ date('Y') }} {{ config('portal.name') }}
    </footer>
</body>
</html>
