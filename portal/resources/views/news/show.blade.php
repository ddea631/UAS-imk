<x-layouts.public :title="$news->title" active="news">
    <div class="bg-light-surface-container-low">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg py-gutter-lg lg:py-12 flex flex-col gap-gutter-lg">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm lg:gap-gutter-md">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-xs font-label text-label-md text-light-on-surface-variant">
                    <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('news.index') }}" class="hover:text-light-primary">Berita</a>
                    <span aria-hidden="true">/</span>
                    <span class="text-light-primary">Detail Berita</span>
                </nav>
                <a href="{{ route('news.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md lg:text-label-lg text-light-primary hover:text-light-secondary transition-colors">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Daftar Berita</span>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
                <article class="lg:col-span-8 bg-light-surface-container-lowest border border-light-outline-variant rounded-md lg:rounded-lg p-gutter-md lg:p-gutter-xl flex flex-col gap-gutter-lg">
                    <header class="flex flex-col gap-gutter-md">
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <span role="status" class="inline-flex items-center px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container">
                                <span class="font-label text-label-sm">Berita Kampus</span>
                            </span>
                            <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $news->published_at?->translatedFormat('d F Y') ?? '-' }}</span>
                            <span class="text-light-outline-variant">·</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">{{ $news->readingMinutes() }} menit baca</span>
                        </div>

                        <h1 class="font-display text-headline-lg-mobile lg:text-headline-lg text-light-primary text-balance">
                            {{ $news->title }}
                        </h1>

                        <div class="flex flex-wrap items-center justify-between gap-gutter-sm py-gutter-sm border-t border-b border-light-outline-variant">
                            <div class="flex items-center gap-gutter-sm">
                                <div class="w-9 h-9 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center font-label text-label-md">HP</div>
                                <div class="flex flex-col">
                                    <span class="font-label text-label-md text-light-primary">Humas &amp; Publikasi</span>
                                    <span class="font-body text-body-sm text-light-on-surface-variant">{{ config('portal.name') }}</span>
                                </div>
                            </div>

                            <button type="button"
                                x-data="{
                                    copied: false,
                                    copy() {
                                        const done = () => { this.copied = true; setTimeout(() => this.copied = false, 2000); };
                                        if (navigator.clipboard && window.isSecureContext) {
                                            navigator.clipboard.writeText(window.location.href).then(done).catch(() => {});
                                        } else {
                                            const input = document.createElement('textarea');
                                            input.value = window.location.href;
                                            input.style.position = 'fixed';
                                            input.style.opacity = '0';
                                            document.body.appendChild(input);
                                            input.focus();
                                            input.select();
                                            try { document.execCommand('copy'); done(); } catch (error) {}
                                            document.body.removeChild(input);
                                        }
                                    }
                                }"
                                @click="copy()"
                                class="inline-flex items-center gap-gutter-xs px-3.5 py-1.5 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container-low font-label text-label-md transition-colors">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">share</span>
                                <span x-text="copied ? 'Tautan Tersalin!' : 'Salin Tautan'">Salin Tautan</span>
                            </button>
                        </div>
                    </header>

                    @if ($news->image_url)
                        <figure class="flex flex-col gap-gutter-xs">
                            <img src="{{ $news->image_url }}" alt="{{ $news->title }}" class="w-full h-52 sm:h-72 lg:h-[380px] object-cover rounded-md border border-light-outline-variant">
                            <figcaption class="font-body text-body-sm text-light-on-surface-variant">{{ $news->title }}</figcaption>
                        </figure>
                    @endif

                    <div class="font-body text-body-md lg:text-body-lg text-light-on-surface max-w-prose whitespace-pre-line text-pretty">{{ $news->content }}</div>

                    <footer class="pt-gutter-md border-t border-light-outline-variant flex flex-wrap items-center gap-gutter-sm">
                        <a href="{{ route('news.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-primary hover:text-light-secondary transition-colors">
                            <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_back</span>
                            <span>Kembali ke Daftar Berita</span>
                        </a>
                    </footer>
                </article>

                <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
                    <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md lg:rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
                        <h2 class="font-headline text-title-lg text-light-primary">Berita Terkait</h2>

                        @if ($relatedNews->isNotEmpty())
                            <div class="flex flex-col divide-y divide-light-outline-variant">
                                @foreach ($relatedNews as $related)
                                    @php
                                        $relatedImages = ['/images/news_robotics.jpg', '/images/news_solar.jpg', '/images/news_symposium.jpg'];
                                        $relatedImage = $related->image_url ?: $relatedImages[$related->id % count($relatedImages)];
                                    @endphp
                                    <a href="{{ route('news.show', $related) }}" class="py-gutter-sm first:pt-0 last:pb-0 flex gap-gutter-sm group">
                                        <img src="{{ $relatedImage }}" alt="{{ $related->title }}" loading="lazy" class="w-20 h-16 rounded object-cover shrink-0">
                                        <div class="flex flex-col gap-gutter-xs">
                                            <span class="font-label text-label-sm text-light-secondary">{{ $related->published_at?->translatedFormat('d M Y') ?? '-' }}</span>
                                            <h3 class="font-title text-body-md font-semibold text-light-primary group-hover:text-light-secondary text-balance">{{ $related->title }}</h3>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <p class="font-body text-body-sm text-light-on-surface-variant">Belum ada berita lain.</p>
                        @endif
                    </div>

                    <div class="bg-light-primary text-light-on-primary rounded-md lg:rounded-lg p-gutter-lg flex flex-col gap-gutter-sm">
                        <span class="font-label text-label-sm text-light-secondary-container uppercase">Repositori Ilmiah</span>
                        <h3 class="font-headline text-title-lg text-light-on-primary">Telusuri Publikasi Riset Dosen</h3>
                        <p class="font-body text-body-sm text-light-on-primary-container text-pretty">
                            Akses makalah ilmiah, prosiding, dan buku yang ditulis oleh dosen peneliti {{ config('portal.name') }}.
                        </p>
                        <a href="{{ route('publications.index') }}" class="mt-gutter-xs inline-flex items-center justify-center gap-gutter-xs px-4 py-2.5 rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-accent-orange hover:text-light-on-accent-orange transition-colors">
                            <span>Buka Riset &amp; Publikasi</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</x-layouts.public>
