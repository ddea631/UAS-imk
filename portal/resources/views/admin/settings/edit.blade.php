<x-layouts.admin title="Pengaturan Teks Beranda" subtitle="Ubah teks hero, sambutan rektor, serta visi dan misi institut">
    <form method="POST" action="{{ route('admin.settings.update') }}" class="max-w-3xl bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
        @csrf
        @method('PUT')

        <div class="flex items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
            <h2 class="font-headline text-title-lg text-light-primary">Teks Halaman Beranda</h2>
            <span class="px-2.5 py-0.5 rounded-full bg-light-surface-container text-light-primary font-label text-label-sm">Pengaturan</span>
        </div>

        <x-admin.input name="hero_title" label="Judul Hero" :value="$settings->get('hero_title', '')" placeholder="Masukkan judul utama halaman beranda" required />
        <x-admin.textarea name="hero_subtitle" label="Subjudul Hero" :value="$settings->get('hero_subtitle', '')" :rows="2" placeholder="Masukkan subjudul hero" required />
        <x-admin.textarea name="rector_welcome" label="Sambutan Rektor" :value="$settings->get('rector_welcome', '')" :rows="4" placeholder="Masukkan teks sambutan rektor" required />
        <x-admin.textarea name="vision" label="Visi" :value="$settings->get('vision', '')" :rows="3" placeholder="Masukkan visi institut" required />
        <x-admin.textarea name="mission" label="Misi" :value="$settings->get('mission', '')" :rows="5" placeholder="Tuliskan poin misi, satu baris per poin" hint="Satu baris untuk setiap poin misi." required />

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm pt-gutter-xs">
            <button type="submit" class="flex-1 inline-flex items-center justify-center gap-gutter-xs px-4 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>Simpan Perubahan</span>
            </button>
            <a href="{{ route('home') }}" class="px-4 py-2.5 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container font-label text-label-lg text-center transition-colors">
                Lihat Beranda
            </a>
        </div>
    </form>
</x-layouts.admin>
