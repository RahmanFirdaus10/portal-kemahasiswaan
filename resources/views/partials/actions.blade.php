<div class="inline-flex items-center justify-end gap-2">
    <a href="{{ $edit }}"
       class="inline-flex min-h-9 items-center justify-center rounded-sm border border-outline-variant bg-surface-container-low px-3 py-1.5 font-label text-label-md text-on-surface transition-colors duration-150 hover:bg-surface-container">
        Edit
    </a>
    {{-- Alpine: minta konfirmasi sebelum menghapus --}}
    <form method="POST" action="{{ $delete }}" x-data @submit="if (!confirm('Hapus data ini?')) $event.preventDefault()">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="inline-flex min-h-9 items-center justify-center rounded-sm bg-error-container px-3 py-1.5 font-label text-label-md text-on-error-container transition-opacity duration-150 hover:opacity-90">
            Hapus
        </button>
    </form>
</div>
