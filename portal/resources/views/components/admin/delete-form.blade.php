@props(['action', 'label' => 'Hapus'])

<form method="POST" action="{{ $action }}" onsubmit="return confirm('Yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.')" {{ $attributes->merge(['class' => 'inline-flex']) }}>
    @csrf
    @method('DELETE')
    <button type="submit" class="px-2.5 py-1.5 rounded border border-light-error text-light-error hover:bg-light-error-container font-label text-label-sm transition-colors">{{ $label }}</button>
</form>
