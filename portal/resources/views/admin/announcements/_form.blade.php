@php
    $isEdit = isset($announcement);
    $action = $isEdit ? route('admin.announcements.update', $announcement) : route('admin.announcements.store');
    $publishedAt = $isEdit && $announcement->published_at ? $announcement->published_at->format('Y-m-d\TH:i') : '';
@endphp

<form method="POST" action="{{ $action }}" class="max-w-3xl bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="flex items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
        <h2 class="font-headline text-title-lg text-light-primary">{{ $isEdit ? 'Ubah Pengumuman' : 'Tambah Pengumuman' }}</h2>
        <span class="px-2.5 py-0.5 rounded-full bg-light-surface-container text-light-primary font-label text-label-sm">Form Pengumuman</span>
    </div>

    <x-admin.input name="title" label="Judul Pengumuman" :value="$announcement->title ?? ''" placeholder="Masukkan judul pengumuman" required />
    <x-admin.textarea name="content" label="Isi Pengumuman" :value="$announcement->content ?? ''" :rows="8" placeholder="Tulis isi pengumuman secara lengkap" required />
    <x-admin.input name="published_at" label="Tanggal Terbit" type="datetime-local" :value="$publishedAt" hint="Kosongkan jika pengumuman belum dijadwalkan terbit." />

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm pt-gutter-xs">
        <button type="submit" class="flex-1 inline-flex items-center justify-center gap-gutter-xs px-4 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
            <span>Simpan Pengumuman</span>
        </button>
        <a href="{{ route('admin.announcements.index') }}" class="px-4 py-2.5 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container font-label text-label-lg text-center transition-colors">
            Batal
        </a>
    </div>
</form>
