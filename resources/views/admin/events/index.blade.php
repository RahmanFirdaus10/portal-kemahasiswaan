@extends('layouts.admin')
@section('title', 'Admin Agenda')

@section('admin')
<div class="mb-4 flex items-center justify-between">
    <h1 class="text-2xl font-bold">Agenda</h1>
    <a href="{{ route('admin.events.create') }}" class="btn">Tambah</a>
</div>
<div class="card overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead><tr><th class="p-2">Judul</th><th class="p-2">Waktu</th><th class="p-2">Aksi</th></tr></thead>
        <tbody>
            @forelse ($events as $item)
                <tr class="border-t">
                    <td class="p-2">{{ $item->title }}</td>
                    <td class="p-2">{{ $item->starts_at->format('d/m/Y H:i') }}</td>
                    <td class="p-2">@include('partials.actions', ['edit' => route('admin.events.edit', $item), 'delete' => route('admin.events.destroy', $item)])</td>
                </tr>
            @empty
                <tr><td colspan="3" class="p-2">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $events->links() }}</div>
@endsection
