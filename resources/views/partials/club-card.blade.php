@php
    $categoryStyles = [
        'Keilmuan' => 'bg-primary-container text-on-primary-container',
        'Olahraga' => 'bg-secondary-container text-on-secondary-container',
        'Seni' => 'bg-tertiary-container text-on-tertiary-container',
        'Kerohanian' => 'bg-warning-container text-on-warning-container',
        'Sosial' => 'bg-success-container text-on-success-container',
    ];
    $badgeClass = $categoryStyles[$club->category] ?? 'bg-surface-container-low text-on-surface-variant';
@endphp
<article class="flex h-full min-w-0 flex-col justify-between gap-4 rounded-xl border border-outline-variant bg-surface-container-lowest p-5 transition-colors duration-150 hover:border-primary/50 sm:p-6">
    <div class="flex min-w-0 flex-col gap-3">
        <div class="flex items-start justify-between gap-3">
            @if ($club->logo_url)
                <img src="{{ $club->logo_url }}" alt="Logo {{ $club->name }}" class="h-12 w-12 shrink-0 rounded-lg border border-outline-variant object-cover">
            @else
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg font-headline text-title-md {{ $badgeClass }}" aria-hidden="true">
                    {{ mb_strtoupper(mb_substr($club->name, 0, 2)) }}
                </span>
            @endif
            <span class="badge {{ $badgeClass }}">{{ $club->category }}</span>
        </div>

        <div class="min-w-0">
            <h3 class="break-words font-headline text-title-lg text-on-surface">{{ $club->name }}</h3>
            <p class="mt-1.5 break-words font-body text-body-md text-on-surface-variant">{{ Str::limit($club->description, 110) }}</p>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-outline-variant pt-3">
        <span class="min-w-0 truncate font-label text-label-sm text-on-surface-variant">
            {{ $club->schedule ?: ($club->leader ? 'Ketua: '.$club->leader : $club->category) }}
        </span>
        <a href="{{ route('clubs.show', $club) }}" class="inline-flex shrink-0 items-center gap-1 font-label text-label-lg text-primary hover:underline">
            <span>Lihat Detail</span>
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
        </a>
    </div>
</article>
