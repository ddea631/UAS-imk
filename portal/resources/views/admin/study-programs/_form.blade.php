@php
    $isEdit = isset($studyProgram);
    $action = $isEdit ? route('admin.study-programs.update', $studyProgram) : route('admin.study-programs.store');
    $levelOptions = ['D3' => 'D3', 'D4' => 'D4', 'S1' => 'S1', 'S2' => 'S2', 'S3' => 'S3'];
@endphp

<form method="POST" action="{{ $action }}" class="max-w-3xl bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="flex items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
        <h2 class="font-headline text-title-lg text-light-primary">{{ $isEdit ? 'Ubah Program Studi' : 'Tambah Program Studi' }}</h2>
        <span class="px-2.5 py-0.5 rounded-full bg-light-surface-container text-light-primary font-label text-label-sm">Form Program Studi</span>
    </div>

    <x-admin.input name="name" label="Nama Program Studi" :value="$studyProgram->name ?? ''" placeholder="Contoh: Teknik Informatika" required />
    <x-admin.select name="level" label="Jenjang" :options="$levelOptions" :value="$studyProgram->level ?? 'S1'" required />
    <x-admin.textarea name="description" label="Deskripsi" :value="$studyProgram->description ?? ''" :rows="4" placeholder="Jelaskan fokus dan keunggulan program studi" />

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm pt-gutter-xs">
        <button type="submit" class="flex-1 inline-flex items-center justify-center gap-gutter-xs px-4 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
            <span>Simpan Program Studi</span>
        </button>
        <a href="{{ route('admin.study-programs.index') }}" class="px-4 py-2.5 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container font-label text-label-lg text-center transition-colors">
            Batal
        </a>
    </div>
</form>
