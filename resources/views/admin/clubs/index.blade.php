@extends('layouts.admin')
@section('title', 'Admin UKM')

@section('admin')
<div class="mb-4 flex items-center justify-between">
    <h1 class="text-2xl font-bold">UKM</h1>
    <a href="{{ route('admin.clubs.create') }}" class="btn">Tambah</a>
</div>
<div class="card overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead><tr><th class="p-2">Nama</th><th class="p-2">Kategori</th><th class="p-2">Aksi</th></tr></thead>
        <tbody>
            @forelse ($clubs as $item)
                <tr class="border-t">
                    <td class="p-2">{{ $item->name }}</td>
                    <td class="p-2">{{ $item->category }}</td>
                    <td class="p-2">@include('partials.actions', ['edit' => route('admin.clubs.edit', $item->id), 'delete' => route('admin.clubs.destroy', $item->id)])</td>
                </tr>
            @empty
                <tr><td colspan="3" class="p-2">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $clubs->links() }}</div>
@endsection
