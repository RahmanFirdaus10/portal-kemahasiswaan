<a href="{{ route('clubs.show', $club) }}" class="card block hover:border-blue-400">
    @if ($club->logo_url)
        <img src="{{ $club->logo_url }}" alt="Logo {{ $club->name }}" class="mb-3 h-16 w-16 rounded-lg object-cover">
    @endif
    <span class="text-xs font-semibold uppercase text-blue-700">{{ $club->category }}</span>
    <h3 class="mt-1 text-lg font-bold">{{ $club->name }}</h3>
    <p class="mt-2 text-sm text-slate-600">{{ Str::limit($club->description, 100) }}</p>
</a>
