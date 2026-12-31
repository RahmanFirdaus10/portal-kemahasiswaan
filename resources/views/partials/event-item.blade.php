@php
    $categoryStyles = [
        'Keilmuan' => 'bg-primary-container text-on-primary-container',
        'Olahraga' => 'bg-secondary-container text-on-secondary-container',
        'Seni' => 'bg-tertiary-container text-on-tertiary-container',
        'Kerohanian' => 'bg-warning-container text-on-warning-container',
        'Sosial' => 'bg-success-container text-on-success-container',
    ];
    $eventBadgeClass = $categoryStyles[$event->club->category ?? ''] ?? 'bg-secondary-container text-on-secondary-container';
    $showClubLink = $showClubLink ?? true;
    $timeLabel = $event->starts_at->format('H.i');
    if ($event->ends_at && $event->ends_at->ne($event->starts_at)) {
        $timeLabel .= ' – '.$event->ends_at->format('H.i');
    }
    $timeLabel .= ' WITA';
@endphp
<article class="flex min-w-0 flex-col gap-4 rounded-xl border border-outline-variant bg-surface-container-lowest p-5 sm:flex-row sm:items-start sm:justify-between">
    <div class="flex min-w-0 items-start gap-4">
        <div class="flex w-16 shrink-0 flex-col items-center justify-center rounded-md bg-primary-container py-2.5 text-on-primary-container sm:w-[72px]">
            <span class="font-mono text-headline-sm leading-none tabular-nums sm:text-headline-md">{{ $event->starts_at->format('d') }}</span>
            <span class="mt-1 font-label text-label-sm uppercase">{{ $event->starts_at->translatedFormat('M') }}</span>
            <span class="font-label text-[11px] leading-tight text-on-primary-container/80 tabular-nums">{{ $event->starts_at->format('Y') }}</span>
        </div>

        <div class="flex min-w-0 flex-col gap-1.5">
            @if ($event->club)
                <span class="inline-flex self-start rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $eventBadgeClass }}">{{ $event->club->name }}</span>
            @endif
            <h3 class="break-words font-headline text-title-md text-on-surface">{{ $event->title }}</h3>
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 font-body text-body-md text-on-surface-variant">
                <span class="inline-flex items-center gap-1.5 tabular-nums">
                    <svg class="h-4 w-4 shrink-0 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ $timeLabel }}</span>
                </span>
                <span class="inline-flex min-w-0 items-center gap-1.5">
                    <svg class="h-4 w-4 shrink-0 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="break-words">{{ $event->location }}</span>
                </span>
            </div>
            @if ($event->description)
                <p class="mt-0.5 break-words font-body text-body-md text-on-surface-variant">{{ $event->description }}</p>
            @endif
        </div>
    </div>

    @if ($showClubLink && $event->club)
        <a href="{{ route('clubs.show', $event->club) }}" class="btn-muted shrink-0 self-start whitespace-nowrap sm:self-center">
            Detail UKM
        </a>
    @endif
</article>
