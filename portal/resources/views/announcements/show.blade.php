<x-layouts.public :title="$announcement->title" active="announcements">
    <div class="bg-light-surface-container-low">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg py-gutter-lg lg:py-12 flex flex-col gap-gutter-lg">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm lg:gap-gutter-md">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-xs font-label text-label-md text-light-on-surface-variant">
                    <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('announcements.index') }}" class="hover:text-light-primary">Pengumuman</a>
                    <span aria-hidden="true">/</span>
                    <span class="text-light-primary">Detail Pengumuman</span>
                </nav>
                <a href="{{ route('announcements.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md lg:text-label-lg text-light-primary hover:text-light-secondary transition-colors">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Daftar Pengumuman</span>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
                <article class="lg:col-span-8 bg-light-surface-container-lowest border border-light-outline-variant rounded-md lg:rounded-lg p-gutter-md lg:p-gutter-xl flex flex-col gap-gutter-lg">
                    <header class="flex flex-col gap-gutter-md">
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <span role="status" class="inline-flex items-center px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container">
                                <span class="font-label text-label-sm">Pengumuman</span>
                            </span>
                            <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $announcement->published_at?->translatedFormat('d F Y') ?? '-' }}</span>
                        </div>

                        <h1 class="font-display text-headline-lg-mobile lg:text-headline-lg text-light-primary text-balance">
                            {{ $announcement->title }}
                        </h1>
                    </header>

                    <div class="font-body text-body-md lg:text-body-lg text-light-on-surface max-w-prose whitespace-pre-line text-pretty border-t border-light-outline-variant pt-gutter-lg">{{ $announcement->content }}</div>

                    <footer class="pt-gutter-md border-t border-light-outline-variant flex flex-wrap items-center gap-gutter-sm">
                        <a href="{{ route('announcements.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-primary hover:text-light-secondary transition-colors">
                            <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_back</span>
                            <span>Kembali ke Daftar Pengumuman</span>
                        </a>
                    </footer>
                </article>

                <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
                    <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md lg:rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
                        <h2 class="font-headline text-title-lg text-light-primary">Pengumuman Lainnya</h2>

                        @if ($otherAnnouncements->isNotEmpty())
                            <div class="flex flex-col divide-y divide-light-outline-variant">
                                @foreach ($otherAnnouncements as $other)
                                    <a href="{{ route('announcements.show', $other) }}" class="py-gutter-sm first:pt-0 last:pb-0 flex flex-col gap-gutter-xs group">
                                        <span class="font-label text-label-sm text-light-secondary">{{ $other->published_at?->translatedFormat('d M Y') ?? '-' }}</span>
                                        <h3 class="font-title text-body-md font-semibold text-light-primary group-hover:text-light-secondary text-balance">{{ $other->title }}</h3>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <p class="font-body text-body-sm text-light-on-surface-variant">Belum ada pengumuman lain.</p>
                        @endif
                    </div>

                    <div class="bg-light-primary text-light-on-primary rounded-md lg:rounded-lg p-gutter-lg flex flex-col gap-gutter-sm">
                        <span class="font-label text-label-sm text-light-secondary-container uppercase">Kabar Kampus</span>
                        <h3 class="font-headline text-title-lg text-light-on-primary">Ikuti Berita Terbaru Kampus</h3>
                        <p class="font-body text-body-sm text-light-on-primary-container text-pretty">
                            Dapatkan informasi terbaru mengenai riset, prestasi, dan agenda akademik {{ config('portal.name') }}.
                        </p>
                        <a href="{{ route('news.index') }}" class="mt-gutter-xs inline-flex items-center justify-center gap-gutter-xs px-4 py-2.5 rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-accent-orange hover:text-light-on-accent-orange transition-colors">
                            <span>Buka Berita Kampus</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</x-layouts.public>
