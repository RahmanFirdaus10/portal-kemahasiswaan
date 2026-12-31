@extends('layouts.admin')
@section('title', 'Admin UKM')

@section('admin')
@php
    $categoryStyles = [
        'Keilmuan' => 'bg-primary-container text-on-primary-container',
        'Olahraga' => 'bg-secondary-container text-on-secondary-container',
        'Seni' => 'bg-tertiary-container text-on-tertiary-container',
        'Kerohanian' => 'bg-warning-container text-on-warning-container',
        'Sosial' => 'bg-success-container text-on-success-container',
    ];
@endphp

<div class="flex flex-wrap items-center justify-between gap-4">
    <div class="min-w-0">
        <h1 class="font-headline text-headline-md text-on-surface sm:text-headline-lg">Manajemen Data UKM</h1>
        <p class="mt-1 font-body text-body-md text-on-surface-variant">
            Tambah, perbarui, atau hapus data Unit Kegiatan Mahasiswa yang tampil di portal publik.
        </p>
    </div>
    <a href="{{ route('admin.clubs.create') }}" class="btn shrink-0 whitespace-nowrap">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        <span>Tambah UKM</span>
    </a>
</div>

<div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12 lg:gap-8">
    <section class="flex min-w-0 flex-col gap-2 lg:col-span-8">
        <p class="font-label text-label-sm text-on-surface-variant lg:hidden">Geser tabel ke samping untuk melihat semua kolom &rarr;</p>
        <div class="overflow-x-auto rounded-xl border border-outline-variant bg-surface-container-lowest">
            <table class="w-full min-w-[600px] border-collapse text-left">
                <thead class="border-b border-outline-variant bg-surface-container-low">
                    <tr>
                        <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-variant">Nama UKM</th>
                        <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-variant">Kategori</th>
                        <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-variant">Ketua</th>
                        <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-variant">Kontak</th>
                        <th scope="col" class="px-4 py-3.5 text-right font-label text-label-md text-on-surface-variant">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($clubs as $item)
                        @php
                            $badgeClass = $categoryStyles[$item->category] ?? 'bg-surface-container-low text-on-surface-variant';
                        @endphp
                        <tr class="transition-colors duration-150 hover:bg-surface-container-low/60">
                            <td class="px-4 py-4">
                                <div class="font-title text-title-md text-on-surface">{{ $item->name }}</div>
                                <div class="font-label text-label-sm text-on-surface-variant tabular-nums">{{ $item->events_count }} agenda</div>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4">
                                <span class="badge {{ $badgeClass }}">{{ $item->category }}</span>
                            </td>
                            <td class="px-4 py-4 font-body text-body-md text-on-surface-variant">{{ $item->leader ?: '-' }}</td>
                            <td class="px-4 py-4 font-body text-body-md text-on-surface-variant tabular-nums">{{ $item->contact ?: '-' }}</td>
                            <td class="whitespace-nowrap px-4 py-4 text-right">
                                @include('partials.actions', [
                                    'edit' => route('admin.clubs.edit', $item->id),
                                    'delete' => route('admin.clubs.destroy', $item->id),
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center font-body text-body-md text-on-surface-variant">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($clubs->hasPages())
            <div class="mt-2 overflow-x-auto">{{ $clubs->links() }}</div>
        @endif
    </section>

    <aside class="min-w-0 rounded-xl border border-outline-variant bg-surface-container-lowest p-5 sm:p-6 lg:col-span-4">
        <h2 class="font-headline text-headline-sm text-on-surface">Form Tambah UKM</h2>
        <form method="POST" action="{{ route('admin.clubs.store') }}" class="mt-4 flex flex-col gap-4">
            @csrf

            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Nama UKM</span>
                <input name="name" value="{{ old('name') }}" placeholder="Contoh: UKM Fotografi" class="input" required>
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Kategori</span>
                <select name="category" class="input" required>
                    @foreach (\App\Models\Club::CATEGORIES as $item)
                        <option value="{{ $item }}" @selected(old('category') === $item)>{{ $item }}</option>
                    @endforeach
                </select>
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Ketua</span>
                <input name="leader" value="{{ old('leader') }}" placeholder="Nama lengkap ketua UKM" class="input">
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Kontak</span>
                <input name="contact" value="{{ old('contact') }}" placeholder="WhatsApp / Email" class="input">
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Jadwal rutin</span>
                <input name="schedule" value="{{ old('schedule') }}" placeholder="Contoh: Sabtu, 09.00 WITA" class="input">
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Deskripsi</span>
                <textarea name="description" rows="3" placeholder="Jelaskan fokus kegiatan UKM..." class="input" required>{{ old('description') }}</textarea>
            </label>

            <button type="submit" class="btn w-full">Simpan Data UKM</button>
        </form>
    </aside>
</div>
@endsection
