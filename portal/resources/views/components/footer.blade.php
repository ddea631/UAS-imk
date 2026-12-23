<footer class="bg-light-primary text-light-on-primary">
    <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl">
        <div class="sm:col-span-2 lg:col-span-5 flex flex-col gap-gutter-md">
            <div class="flex items-center gap-gutter-sm">
                <div class="w-9 h-9 rounded bg-light-secondary text-light-on-secondary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">school</span>
                </div>
                <span class="font-headline text-title-lg text-light-on-primary">{{ config('portal.name') }}</span>
            </div>
            <p class="font-body text-body-md text-light-on-primary-container max-w-sm">
                {{ config('portal.address') }}
            </p>
            <p class="font-mono text-mono-sm text-light-on-primary-container">
                {{ config('portal.email') }} · {{ config('portal.phone') }}
            </p>
        </div>

        <div class="lg:col-span-2 flex flex-col gap-gutter-sm">
            <h2 class="font-label text-label-lg text-light-on-primary">Akademik</h2>
            <a href="{{ route('home') }}#prodi" class="font-body text-body-sm text-light-on-primary-container hover:text-light-on-primary">Program Studi</a>
            <a href="{{ route('home') }}#fasilitas" class="font-body text-body-sm text-light-on-primary-container hover:text-light-on-primary">Fasilitas Kampus</a>
            <a href="{{ route('announcements.index') }}" class="font-body text-body-sm text-light-on-primary-container hover:text-light-on-primary">Pengumuman</a>
        </div>

        <div class="lg:col-span-2 flex flex-col gap-gutter-sm">
            <h2 class="font-label text-label-lg text-light-on-primary">Riset</h2>
            <a href="{{ route('publications.index') }}" class="font-body text-body-sm text-light-on-primary-container hover:text-light-on-primary">Daftar Publikasi</a>
            <a href="{{ route('publications.index') }}" class="font-body text-body-sm text-light-on-primary-container hover:text-light-on-primary">Profil Peneliti</a>
            <a href="{{ route('news.index') }}" class="font-body text-body-sm text-light-on-primary-container hover:text-light-on-primary">Berita Kampus</a>
        </div>

        <div class="lg:col-span-3 flex flex-col gap-gutter-sm">
            <h2 class="font-label text-label-lg text-light-on-primary">Sistem & Layanan</h2>
            <a href="{{ route('login') }}" class="font-body text-body-sm text-light-on-primary-container hover:text-light-on-primary">Login Portal Admin</a>
            <a href="{{ route('publications.index') }}" class="font-body text-body-sm text-light-on-primary-container hover:text-light-on-primary">Repositori Ilmiah</a>
            <a href="{{ route('news.index') }}" class="font-body text-body-sm text-light-on-primary-container hover:text-light-on-primary">Berita & Agenda</a>
        </div>
    </div>

    <div class="border-t border-light-on-primary-container/20">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg py-gutter-md flex flex-col sm:flex-row items-start sm:items-center justify-between gap-gutter-xs text-light-on-primary-container">
            <span class="font-body text-body-sm">© {{ date('Y') }} {{ config('portal.name') }}. Seluruh hak cipta dilindungi.</span>
            <span class="font-body text-body-sm">Portal Akademik & Riset Terpadu</span>
        </div>
    </div>
</footer>
