<div class="flex gap-3">
    <a href="{{ $edit }}" class="text-blue-700">Edit</a>
    {{-- Alpine: minta konfirmasi sebelum menghapus --}}
    <form method="POST" action="{{ $delete }}" x-data @submit="if (!confirm('Hapus data ini?')) $event.preventDefault()">
        @csrf
        @method('DELETE')
        <button class="text-red-600">Hapus</button>
    </form>
</div>
