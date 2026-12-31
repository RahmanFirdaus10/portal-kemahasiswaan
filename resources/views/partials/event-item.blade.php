<article class="card flex gap-4">
    <div class="shrink-0 text-center">
        <p class="text-2xl font-bold text-blue-800">{{ $event->starts_at->format('d') }}</p>
        <p class="text-xs uppercase">{{ $event->starts_at->translatedFormat('M Y') }}</p>
    </div>
    <div class="min-w-0">
        <h3 class="font-bold">{{ $event->title }}</h3>
        <p class="text-sm text-slate-600">{{ $event->club->name }} &middot; {{ $event->starts_at->format('H:i') }} WITA &middot; {{ $event->location }}</p>
        @if ($event->description)
            <p class="mt-1 text-sm">{{ $event->description }}</p>
        @endif
    </div>
</article>
