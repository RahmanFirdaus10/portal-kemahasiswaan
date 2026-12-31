@extends('layouts.admin')
@section('title', 'Admin Berita dan Pengumuman')

@section('admin')
<div class="mb-4 flex items-center justify-between">
    <h1 class="text-2xl font-bold">Berita dan Pengumuman</h1>
    <a href="{{ route('admin.posts.create') }}" class="btn">Tambah</a>
</div>
<div class="card overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead><tr><th class="p-2">Judul</th><th class="p-2">Jenis</th><th class="p-2">Aksi</th></tr></thead>
        <tbody>
            @forelse ($posts as $item)
                <tr class="border-t">
                    <td class="p-2">{{ $item->title }}</td>
                    <td class="p-2">{{ $item->type }}</td>
                    <td class="p-2">@include('partials.actions', ['edit' => route('admin.posts.edit', $item), 'delete' => route('admin.posts.destroy', $item)])</td>
                </tr>
            @empty
                <tr><td colspan="3" class="p-2">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $posts->links() }}</div>
@endsection
