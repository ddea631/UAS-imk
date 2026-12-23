@php
    $isEdit = isset($facility);
    $action = $isEdit ? route('admin.facilities.update', $facility) : route('admin.facilities.store');
@endphp

<form method="POST" action="{{ $action }}" class="max-w-3xl bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="flex items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
        <h2 class="font-headline text-title-lg text-light-primary">{{ $isEdit ? 'Ubah Fasilitas' : 'Tambah Fasilitas' }}</h2>
        <span class="px-2.5 py-0.5 rounded-full bg-light-surface-container text-light-primary font-label text-label-sm">Form Fasilitas</span>
    </div>

    <x-admin.input name="name" label="Nama Fasilitas" :value="$facility->name ?? ''" placeholder="Contoh: Perpustakaan Pusat" required />
    <x-admin.textarea name="description" label="Deskripsi" :value="$facility->description ?? ''" :rows="4" placeholder="Jelaskan fasilitas yang tersedia" />
    <x-admin.input name="image_url" label="URL Gambar" :value="$facility->image_url ?? ''" placeholder="https://contoh.com/fasilitas.jpg atau /images/fasilitas.jpg" hint="Gunakan URL gambar yang dapat diakses publik." />

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm pt-gutter-xs">
        <button type="submit" class="flex-1 inline-flex items-center justify-center gap-gutter-xs px-4 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
            <span>Simpan Fasilitas</span>
        </button>
        <a href="{{ route('admin.facilities.index') }}" class="px-4 py-2.5 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container font-label text-label-lg text-center transition-colors">
            Batal
        </a>
    </div>
</form>
