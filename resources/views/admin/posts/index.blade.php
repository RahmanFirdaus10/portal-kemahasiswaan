@extends('layouts.admin')
@section('title', 'Admin Berita dan Pengumuman')

@section('admin')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div class="min-w-0">
        <h1 class="font-headline text-headline-md text-on-surface sm:text-headline-lg">Berita dan Pengumuman</h1>
        <p class="mt-1 font-body text-body-md text-on-surface-variant">
            Publikasikan berita kemahasiswaan dan pengumuman penting di beranda.
        </p>
    </div>
    <a href="{{ route('admin.posts.create') }}" class="btn shrink-0 whitespace-nowrap">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        <span>Tambah Tulisan</span>
    </a>
</div>

<div class="flex flex-col gap-2">
    <p class="font-label text-label-sm text-on-surface-variant md:hidden">Geser tabel ke samping untuk melihat semua kolom &rarr;</p>
    <div class="overflow-x-auto rounded-xl border border-outline-variant bg-surface-container-lowest">
        <table class="w-full min-w-[540px] border-collapse text-left">
            <thead class="border-b border-outline-variant bg-surface-container-low">
                <tr>
                    <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-variant">Judul</th>
                    <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-variant">Jenis</th>
                    <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-variant">Terbit</th>
                    <th scope="col" class="px-4 py-3.5 text-right font-label text-label-md text-on-surface-variant">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($posts as $item)
                    @php
                        $typeBadge = $item->type === 'pengumuman'
                            ? 'bg-tertiary-container text-on-tertiary-container'
                            : 'bg-primary-container text-on-primary-container';
                    @endphp
                    <tr class="transition-colors duration-150 hover:bg-surface-container-low/60">
                        <td class="px-4 py-4 font-title text-title-md text-on-surface">{{ $item->title }}</td>
                        <td class="whitespace-nowrap px-4 py-4">
                            <span class="badge capitalize {{ $typeBadge }}">{{ $item->type }}</span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4 font-mono text-mono-md text-on-surface-variant tabular-nums">
                            {{ $item->published_at?->format('d/m/Y') ?? '-' }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-4 text-right">
                            @include('partials.actions', [
                                'edit' => route('admin.posts.edit', $item),
                                'delete' => route('admin.posts.destroy', $item),
                            ])
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center font-body text-body-md text-on-surface-variant">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($posts->hasPages())
    <div class="overflow-x-auto">{{ $posts->links() }}</div>
@endif
@endsection
