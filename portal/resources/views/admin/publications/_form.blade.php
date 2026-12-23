@php
    $isEdit = isset($publication);
    $action = $isEdit ? route('admin.publications.update', $publication) : route('admin.publications.store');
    $typeOptions = \App\Models\Publication::typeLabels();
@endphp

<form method="POST" action="{{ $action }}" class="max-w-3xl bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="flex items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
        <h2 class="font-headline text-title-lg text-light-primary">{{ $isEdit ? 'Ubah Publikasi' : 'Tambah Publikasi' }}</h2>
        <span class="px-2.5 py-0.5 rounded-full bg-light-surface-container text-light-primary font-label text-label-sm">Form Publikasi</span>
    </div>

    <x-admin.input name="title" label="Judul Publikasi" :value="$publication->title ?? ''" placeholder="Masukkan judul artikel atau karya ilmiah" required />

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <x-admin.input name="year" label="Tahun Terbit" type="number" :value="$publication->year ?? date('Y')" min="1900" :max="date('Y') + 1" required />
        <x-admin.select name="type" label="Jenis Publikasi" :options="$typeOptions" :value="$publication->type ?? 'jurnal'" required />
    </div>

    <x-admin.input name="url" label="Tautan DOI / URL" :value="$publication->url ?? ''" placeholder="https://doi.org/..." hint="Opsional. Gunakan URL yang diawali http:// atau https://." />
    <x-admin.input name="keywords" label="Kata Kunci" :value="$publication->keywords ?? ''" placeholder="Contoh: deep learning, pertanian, citra digital" hint="Pisahkan beberapa kata kunci dengan koma." />
    <x-admin.textarea name="abstract" label="Abstrak" :value="$publication->abstract ?? ''" :rows="5" placeholder="Ringkasan tujuan, metode, dan hasil penelitian" />

    <fieldset class="flex flex-col gap-gutter-xs">
        <legend class="font-label text-label-md text-light-primary">Penulis / Dosen Peneliti</legend>
        <p class="font-body text-body-sm text-light-on-surface-variant">Pilih satu atau beberapa dosen yang menjadi penulis publikasi ini.</p>
        <div class="rounded border border-light-outline-variant bg-light-surface p-gutter-sm grid grid-cols-1 sm:grid-cols-2 gap-gutter-xs max-h-64 overflow-y-auto">
            @forelse ($researchers as $researcher)
                <label class="flex items-start gap-gutter-sm rounded px-2.5 py-2 hover:bg-light-surface-container cursor-pointer">
                    <input type="checkbox" name="researchers[]" value="{{ $researcher->id }}" @checked(in_array($researcher->id, $selectedResearchers, true)) class="mt-0.5 rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                    <span class="flex flex-col">
                        <span class="font-label text-label-md text-light-primary">{{ $researcher->name }}</span>
                        @if ($researcher->expertise)
                            <span class="font-body text-body-sm text-light-on-surface-variant">{{ $researcher->expertise }}</span>
                        @endif
                    </span>
                </label>
            @empty
                <p class="font-body text-body-sm text-light-on-surface-variant sm:col-span-2">Belum ada dosen peneliti. Tambahkan dosen terlebih dahulu.</p>
            @endforelse
        </div>
        @error('researchers')
            <span class="font-body text-body-sm text-light-error">{{ $message }}</span>
        @enderror
        @error('researchers.*')
            <span class="font-body text-body-sm text-light-error">{{ $message }}</span>
        @enderror
    </fieldset>

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm pt-gutter-xs">
        <button type="submit" class="flex-1 inline-flex items-center justify-center gap-gutter-xs px-4 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
            <span>Simpan Publikasi</span>
        </button>
        <a href="{{ route('admin.publications.index') }}" class="px-4 py-2.5 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container font-label text-label-lg text-center transition-colors">
            Batal
        </a>
    </div>
</form>
