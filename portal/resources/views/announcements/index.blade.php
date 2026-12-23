<x-layouts.public title="Pengumuman" active="announcements">
    {{-- Tajuk Halaman --}}
    <section class="bg-light-primary text-light-on-primary border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-12 flex flex-col gap-gutter-md lg:gap-gutter-lg">
            <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs font-label text-label-md text-light-on-primary-container">
                <a href="{{ route('home') }}" class="hover:text-light-on-primary">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-light-on-primary">Pengumuman</span>
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-gutter-lg lg:gap-gutter-xl">
                <div class="flex flex-col gap-gutter-xs max-w-2xl">
                    <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-primary text-balance">
                        Pengumuman Kampus
                    </h1>
                    <p class="font-body text-body-md lg:text-body-lg text-light-on-primary-container text-pretty">
                        Informasi resmi terkini mengenai jadwal akademik, beasiswa, hibah riset, dan layanan kampus {{ config('portal.name') }}.
                    </p>
                </div>

                <form method="GET" action="{{ route('announcements.index') }}" class="w-full lg:w-80 shrink-0">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="sr-only">Cari pengumuman</span>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">search</span>
                            <input type="search" name="q" value="{{ $search }}" placeholder="Cari pengumuman..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
                            <button type="submit" class="sr-only">Cari</button>
                        </div>
                    </label>
                </form>
            </div>
        </div>
    </section>

    {{-- Tab Konten --}}
    <section class="bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg py-gutter-md flex flex-wrap items-center justify-between gap-gutter-sm lg:gap-gutter-md">
            <div class="flex flex-wrap items-center gap-gutter-sm" role="navigation" aria-label="Navigasi berita dan pengumuman">
                <a href="{{ route('news.index') }}" class="px-4 py-1.5 rounded-full bg-light-surface-container text-light-on-surface-variant hover:bg-light-surface-container-high font-label text-label-md transition-colors">Berita</a>
                <a href="{{ route('announcements.index') }}" aria-current="page" class="px-4 py-1.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-md">Pengumuman</a>
            </div>
            <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">
                Menampilkan {{ $announcements->total() }} pengumuman
            </span>
        </div>
    </section>

    <div class="bg-light-surface-container-low">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg py-gutter-lg lg:py-12 flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            @if ($featured)
                <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md lg:rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                    <div class="flex flex-wrap items-center gap-gutter-sm">
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Pengumuman Terbaru</span>
                        <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $featured->published_at?->translatedFormat('d M Y') ?? '-' }}</span>
                    </div>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary text-balance">
                        <a href="{{ route('announcements.show', $featured) }}" class="hover:text-light-secondary transition-colors">{{ $featured->title }}</a>
                    </h2>
                    <p class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant max-w-3xl text-pretty">
                        {{ \Illuminate\Support\Str::limit(strip_tags($featured->content), 260) }}
                    </p>
                    <a href="{{ route('announcements.show', $featured) }}" class="self-start inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-secondary hover:text-light-primary transition-colors">
                        <span>Baca Selengkapnya</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </article>
            @endif

            @if ($items->isNotEmpty())
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-md lg:gap-gutter-lg items-stretch">
                    @foreach ($items as $announcement)
                        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-sm hover:border-light-primary transition-colors">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <span class="px-2.5 py-0.5 rounded-full bg-light-surface-container text-light-primary font-label text-label-sm">Pengumuman</span>
                                <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $announcement->published_at?->translatedFormat('d M Y') ?? '-' }}</span>
                            </div>
                            <h3 class="font-title text-title-lg text-light-primary text-balance">
                                <a href="{{ route('announcements.show', $announcement) }}" class="hover:text-light-secondary transition-colors">{{ $announcement->title }}</a>
                            </h3>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                {{ \Illuminate\Support\Str::limit(strip_tags($announcement->content), 180) }}
                            </p>
                            <a href="{{ route('announcements.show', $announcement) }}" class="mt-auto pt-gutter-xs inline-flex items-center gap-gutter-xs font-label text-label-md text-light-secondary hover:text-light-primary transition-colors">
                                <span>Baca Selengkapnya</span>
                                <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_forward</span>
                            </a>
                        </article>
                    @endforeach
                </div>
            @endif

            @if (! $featured && $items->isEmpty())
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-8 lg:p-12 text-center flex flex-col items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-headline-lg text-light-on-surface-variant" aria-hidden="true">campaign</span>
                    <h2 class="font-title text-title-lg text-light-primary">Pengumuman tidak ditemukan</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant max-w-md text-pretty">
                        Coba gunakan kata kunci lain atau kembali ke daftar pengumuman untuk melihat seluruh informasi kampus.
                    </p>
                    <a href="{{ route('announcements.index') }}" class="mt-gutter-xs inline-flex items-center gap-gutter-xs px-4 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-primary-container transition-colors">
                        Lihat Semua Pengumuman
                    </a>
                </div>
            @endif

            @if ($announcements->total() > 0)
                <x-pagination :paginator="$announcements" label="Navigasi halaman pengumuman" />
            @endif
        </div>
    </div>
</x-layouts.public>
