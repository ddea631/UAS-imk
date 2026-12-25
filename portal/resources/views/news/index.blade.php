<x-layouts.public title="Berita" active="news">
    {{-- Tajuk Halaman --}}
    <section class="bg-light-primary text-light-on-primary border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-12 flex flex-col gap-gutter-md lg:gap-gutter-lg">
            <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs font-label text-label-md text-light-on-primary-container">
                <a href="{{ route('home') }}" class="hover:text-light-on-primary">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-light-on-primary">Berita</span>
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-gutter-lg lg:gap-gutter-xl">
                <div class="flex flex-col gap-gutter-xs max-w-2xl">
                    <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-primary text-balance">
                        Kabar &amp; Berita Kampus
                    </h1>
                    <p class="font-body text-body-md lg:text-body-lg text-light-on-primary-container text-pretty">
                        Liputan terkini mengenai riset unggulan, prestasi mahasiswa, agenda akademik, dan kolaborasi industri {{ config('portal.name') }}.
                    </p>
                </div>

                <form method="GET" action="{{ route('news.index') }}" class="w-full lg:w-80 shrink-0">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="sr-only">Cari berita</span>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">search</span>
                            <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul atau topik berita..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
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
                <a href="{{ route('news.index') }}" aria-current="page" class="px-4 py-1.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-md">Berita</a>
                <a href="{{ route('announcements.index') }}" class="px-4 py-1.5 rounded-full bg-light-surface-container text-light-on-surface-variant hover:bg-light-surface-container-high font-label text-label-md transition-colors">Pengumuman</a>
            </div>
            <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">
                Menampilkan {{ $news->total() }} berita
            </span>
        </div>
    </section>

    <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg py-gutter-lg lg:py-12 flex flex-col gap-gutter-lg lg:gap-gutter-xl">
        @if ($featured)
            @php
                $featuredImages = ['/images/news_robotics.jpg', '/images/news_solar.jpg', '/images/news_symposium.jpg'];
                $featuredImage = $featured->image_url ?: $featuredImages[$featured->id % count($featuredImages)];
            @endphp
            <a href="{{ route('news.show', $featured) }}" class="group bg-light-surface-container-lowest border border-light-outline-variant rounded-md lg:rounded-lg overflow-hidden grid grid-cols-1 lg:grid-cols-12 hover:border-light-primary transition-colors">
                <div class="lg:col-span-6">
                    <img src="{{ $featuredImage }}" alt="{{ $featured->title }}" class="w-full h-52 lg:h-full lg:min-h-[320px] object-cover">
                </div>
                <div class="lg:col-span-6 p-gutter-lg lg:p-gutter-xl flex flex-col justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-sm">
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Berita Utama</span>
                            <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $featured->published_at?->translatedFormat('d M Y') ?? '-' }}</span>
                        </div>
                        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary group-hover:text-light-secondary transition-colors text-balance">
                            {{ $featured->title }}
                        </h2>
                        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                            {{ \Illuminate\Support\Str::limit(strip_tags($featured->content), 220) }}
                        </p>
                    </div>
                    <div class="flex items-center justify-between gap-gutter-sm pt-gutter-md border-t border-light-outline-variant">
                        <span class="font-body text-body-sm text-light-on-surface-variant">{{ $featured->readingMinutes() }} menit baca</span>
                        <span class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-secondary">
                            <span>Baca Selengkapnya</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </span>
                    </div>
                </div>
            </a>
        @endif

        @if ($items->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($items as $item)
                    <x-news-card :news="$item" />
                @endforeach
            </div>
        @endif

        @if (! $featured && $items->isEmpty())
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-8 lg:p-12 text-center flex flex-col items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-headline-lg text-light-on-surface-variant" aria-hidden="true">article</span>
                <h2 class="font-title text-title-lg text-light-primary">Berita tidak ditemukan</h2>
                <p class="font-body text-body-md text-light-on-surface-variant max-w-md text-pretty">
                    Coba gunakan kata kunci lain atau kembali ke daftar berita untuk melihat seluruh kabar kampus.
                </p>
                <a href="{{ route('news.index') }}" class="mt-gutter-xs inline-flex items-center gap-gutter-xs px-4 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-primary-container transition-colors">
                    Lihat Semua Berita
                </a>
            </div>
        @endif

        @if ($news->total() > 0)
            <x-pagination :paginator="$news" label="Navigasi halaman berita" />
        @endif
    </div>
</x-layouts.public>
