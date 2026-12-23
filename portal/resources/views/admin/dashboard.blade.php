<x-layouts.admin title="Dasbor Ringkasan Data" :subtitle="'Pembaruan terakhir: '.now()->translatedFormat('d F Y')">
    <x-slot:actions>
        <a href="{{ route('admin.publications.create') }}" class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-accent-orange hover:text-light-on-accent-orange transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Tambah Publikasi</span>
        </a>
    </x-slot:actions>

    <section aria-label="Ringkasan jumlah data" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-gutter-md lg:gap-gutter-lg items-stretch">
        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex flex-col justify-between gap-gutter-sm">
            <div class="flex items-center justify-between gap-gutter-sm">
                <span class="font-label text-label-md text-light-on-surface-variant">Total Publikasi</span>
                <span class="material-symbols-outlined text-title-lg text-light-secondary" aria-hidden="true">menu_book</span>
            </div>
            <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ number_format($counts['publications'], 0, ',', '.') }}</span>
            <span class="font-body text-body-sm text-light-on-surface-variant">Karya ilmiah di repositori</span>
        </article>

        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex flex-col justify-between gap-gutter-sm">
            <div class="flex items-center justify-between gap-gutter-sm">
                <span class="font-label text-label-md text-light-on-surface-variant">Dosen Peneliti</span>
                <span class="material-symbols-outlined text-title-lg text-light-secondary" aria-hidden="true">groups</span>
            </div>
            <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ number_format($counts['researchers'], 0, ',', '.') }}</span>
            <span class="font-body text-body-sm text-light-on-surface-variant">Profil dosen terdaftar</span>
        </article>

        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex flex-col justify-between gap-gutter-sm">
            <div class="flex items-center justify-between gap-gutter-sm">
                <span class="font-label text-label-md text-light-on-surface-variant">Berita &amp; Pengumuman</span>
                <span class="material-symbols-outlined text-title-lg text-light-secondary" aria-hidden="true">newspaper</span>
            </div>
            <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ number_format($counts['news'] + $counts['announcements'], 0, ',', '.') }}</span>
            <span class="font-body text-body-sm text-light-on-surface-variant">{{ $counts['news'] }} berita &middot; {{ $counts['announcements'] }} pengumuman</span>
        </article>

        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex flex-col justify-between gap-gutter-sm">
            <div class="flex items-center justify-between gap-gutter-sm">
                <span class="font-label text-label-md text-light-on-surface-variant">Program Studi</span>
                <span class="material-symbols-outlined text-title-lg text-light-secondary" aria-hidden="true">school</span>
            </div>
            <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ number_format($counts['studyPrograms'], 0, ',', '.') }}</span>
            <span class="font-body text-body-sm text-light-on-surface-variant">{{ $counts['facilities'] }} fasilitas kampus</span>
        </article>
    </section>

    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden">
        <div class="px-gutter-md lg:px-gutter-lg py-gutter-md border-b border-light-outline-variant flex items-center justify-between gap-gutter-sm">
            <h2 class="font-headline text-title-lg text-light-primary">Publikasi Terbaru</h2>
            <a href="{{ route('admin.publications.index') }}" class="font-label text-label-md text-light-secondary hover:text-light-primary">Kelola Semua Publikasi</a>
        </div>

        @if ($recentPublications->isNotEmpty())
            <div class="hidden lg:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-light-surface-container-low border-b border-light-outline-variant font-label text-label-md text-light-on-surface-variant">
                            <th class="px-gutter-lg py-3">Judul &amp; Penulis</th>
                            <th class="px-gutter-md py-3">Jenis</th>
                            <th class="px-gutter-md py-3">Tahun</th>
                            <th class="px-gutter-lg py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant font-body text-body-md">
                        @foreach ($recentPublications as $publication)
                            <tr>
                                <td class="px-gutter-lg py-3.5">
                                    <div class="font-semibold text-light-primary">{{ $publication->title }}</div>
                                    <div class="text-light-on-surface-variant">{{ $publication->researchers->pluck('name')->join(', ') ?: 'Belum ada penulis' }}</div>
                                </td>
                                <td class="px-gutter-md py-3.5">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">{{ $publication->typeLabel() }}</span>
                                </td>
                                <td class="px-gutter-md py-3.5 font-mono text-mono-sm tabular-nums">{{ $publication->year }}</td>
                                <td class="px-gutter-lg py-3.5 text-right">
                                    <a href="{{ route('admin.publications.edit', $publication) }}" class="px-2.5 py-1.5 rounded border border-light-outline-variant text-light-primary hover:bg-light-surface-container font-label text-label-sm">Ubah</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="lg:hidden divide-y divide-light-outline-variant">
                @foreach ($recentPublications as $publication)
                    <article class="p-gutter-md flex flex-col gap-gutter-xs">
                        <div class="flex items-center justify-between gap-gutter-sm">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">{{ $publication->typeLabel() }}</span>
                            <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $publication->year }}</span>
                        </div>
                        <h3 class="font-title text-title-md text-light-primary">{{ $publication->title }}</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $publication->researchers->pluck('name')->join(', ') ?: 'Belum ada penulis' }}</p>
                        <a href="{{ route('admin.publications.edit', $publication) }}" class="mt-gutter-xs inline-flex justify-center px-3 py-1.5 rounded border border-light-outline-variant text-light-primary font-label text-label-sm">Ubah Publikasi</a>
                    </article>
                @endforeach
            </div>
        @else
            <div class="p-gutter-lg text-center">
                <p class="font-body text-body-md text-light-on-surface-variant">Belum ada publikasi yang ditambahkan.</p>
            </div>
        @endif
    </section>
</x-layouts.admin>
