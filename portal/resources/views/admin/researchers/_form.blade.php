@php
    $isEdit = isset($researcher);
    $action = $isEdit ? route('admin.researchers.update', $researcher) : route('admin.researchers.store');
@endphp

<form method="POST" action="{{ $action }}" class="max-w-3xl bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="flex items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
        <h2 class="font-headline text-title-lg text-light-primary">{{ $isEdit ? 'Ubah Dosen Peneliti' : 'Tambah Dosen Peneliti' }}</h2>
        <span class="px-2.5 py-0.5 rounded-full bg-light-surface-container text-light-primary font-label text-label-sm">Form Dosen</span>
    </div>

    <x-admin.input name="name" label="Nama Lengkap" :value="$researcher->name ?? ''" placeholder="Contoh: Dr. Budi Santoso" required />
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <x-admin.input name="nidn" label="NIDN" :value="$researcher->nidn ?? ''" placeholder="Contoh: 0012345601" hint="Opsional, harus unik jika diisi." />
        <x-admin.select name="study_program_id" label="Program Studi" :options="$studyPrograms" :value="$researcher->study_program_id ?? ''" placeholder="Tanpa program studi" />
    </div>
    <x-admin.input name="expertise" label="Bidang Keahlian" :value="$researcher->expertise ?? ''" placeholder="Contoh: Kecerdasan Buatan, Rekayasa Perangkat Lunak" hint="Pisahkan beberapa bidang dengan koma." />
    <x-admin.input name="photo_url" label="URL Foto" :value="$researcher->photo_url ?? ''" placeholder="https://contoh.com/foto.jpg" hint="Gunakan URL foto yang dapat diakses publik." />

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm pt-gutter-xs">
        <button type="submit" class="flex-1 inline-flex items-center justify-center gap-gutter-xs px-4 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
            <span>Simpan Dosen</span>
        </button>
        <a href="{{ route('admin.researchers.index') }}" class="px-4 py-2.5 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container font-label text-label-lg text-center transition-colors">
            Batal
        </a>
    </div>
</form>
