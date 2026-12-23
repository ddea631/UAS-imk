<x-layouts.public :title="$publication->title" active="publications">
    @php $keywords = $publication->keywordList(); @endphp

    <div class="bg-light-surface-container-low py-gutter-lg lg:py-12">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-md lg:gap-gutter-lg">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm lg:gap-gutter-md">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-xs font-label text-label-md text-light-on-surface-variant">
                    <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('publications.index') }}" class="hover:text-light-primary">Riset &amp; Publikasi</a>
                    <span aria-hidden="true">/</span>
                    <span class="text-light-primary">Detail Publikasi</span>
                </nav>
                <a href="{{ route('publications.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md lg:text-label-lg text-light-primary hover:text-light-secondary transition-colors">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Daftar Publikasi</span>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
                <article class="lg:col-span-8 bg-light-surface-container-lowest border border-light-outline-variant rounded-md lg:rounded-lg p-gutter-md lg:p-gutter-xl flex flex-col gap-gutter-lg">
                    <header class="flex flex-col gap-gutter-md">
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <span role="status" class="inline-flex items-center px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container">
                                <span class="font-label text-label-sm">{{ $publication->typeLabel() }}</span>
                            </span>
                            <span class="px-3 py-1 rounded-full bg-light-surface-container text-light-primary font-mono text-mono-sm tabular-nums">Tahun {{ $publication->year }}</span>
                        </div>

                        <h1 class="font-display text-headline-lg-mobile lg:text-headline-lg text-light-primary text-balance">
                            {{ $publication->title }}
                        </h1>

                        <div class="flex flex-col gap-gutter-xs pt-gutter-sm border-t border-light-outline-variant">
                            <span class="font-label text-label-md text-light-on-surface-variant">Penulis &amp; Peneliti</span>
                            @if ($publication->researchers->isNotEmpty())
                                <div class="flex flex-wrap items-center gap-gutter-sm">
                                    @foreach ($publication->researchers as $researcher)
                                        <a href="{{ route('researchers.show', $researcher) }}" class="inline-flex items-center gap-gutter-xs px-3 py-1.5 rounded bg-light-surface-container-low border border-light-outline-variant hover:border-light-primary font-label text-label-md text-light-primary transition-colors">
                                            <span class="material-symbols-outlined text-body-md text-light-secondary" aria-hidden="true">person</span>
                                            <span>{{ $researcher->name }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <span class="font-body text-body-md text-light-on-surface-variant">Data penulis belum tersedia.</span>
                            @endif
                        </div>
                    </header>

                    <section class="flex flex-col gap-gutter-sm pt-gutter-md border-t border-light-outline-variant">
                        <h2 class="font-headline text-headline-md text-light-primary">Abstrak</h2>
                        @if ($publication->abstract)
                            <p class="font-body text-body-md lg:text-body-lg text-light-on-surface max-w-prose text-pretty whitespace-pre-line">{{ $publication->abstract }}</p>
                        @else
                            <p class="font-body text-body-md text-light-on-surface-variant">Abstrak belum tersedia.</p>
                        @endif
                    </section>

                    <section class="flex flex-col gap-gutter-xs pt-gutter-md border-t border-light-outline-variant">
                        <h2 class="font-label text-label-md text-light-on-surface-variant">Kata Kunci</h2>
                        @if (count($keywords) > 0)
                            <div class="flex flex-wrap items-center gap-gutter-xs">
                                @foreach ($keywords as $keyword)
                                    <span class="px-3 py-1 rounded-full bg-light-surface-container text-light-primary font-label text-label-sm">{{ $keyword }}</span>
                                @endforeach
                            </div>
                        @else
                            <p class="font-body text-body-sm text-light-on-surface-variant">Belum ada kata kunci.</p>
                        @endif
                    </section>
                </article>

                <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
                    <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md lg:rounded-lg p-gutter-lg flex flex-col gap-gutter-sm">
                        <h2 class="font-headline text-title-lg text-light-primary">Tautan Publikasi</h2>

                        @if ($publication->url)
                            <a href="{{ $publication->url }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-gutter-xs px-4 py-2.5 rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-accent-orange hover:text-light-on-accent-orange transition-colors">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                                <span>Buka Tautan Publikasi</span>
                            </a>
                        @else
                            <p class="font-body text-body-sm text-light-on-surface-variant">Tautan publikasi belum tersedia.</p>
                        @endif

                        <button type="button" data-citation="{{ $citation }}"
                            x-data="{
                                copied: false,
                                copy(button) {
                                    const text = button.dataset.citation;
                                    const done = () => { this.copied = true; setTimeout(() => this.copied = false, 2000); };
                                    if (navigator.clipboard && window.isSecureContext) {
                                        navigator.clipboard.writeText(text).then(done).catch(() => {});
                                    } else {
                                        const input = document.createElement('textarea');
                                        input.value = text;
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
                            @click="copy($el)"
                            class="w-full inline-flex items-center justify-center gap-gutter-xs px-4 py-2.5 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container-low font-label text-label-lg transition-colors">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">format_quote</span>
                            <span x-text="copied ? 'Sitasi Tersalin!' : 'Salin Sitasi'">Salin Sitasi</span>
                        </button>
                    </div>

                    <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md lg:rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
                        <h2 class="font-headline text-title-lg text-light-primary">Informasi Bibliografi</h2>
                        <dl class="flex flex-col gap-gutter-sm text-body-sm">
                            <div class="flex flex-col gap-0.5 pb-gutter-xs border-b border-light-outline-variant">
                                <dt class="font-label text-label-sm text-light-on-surface-variant">Tahun Terbit</dt>
                                <dd class="font-mono text-mono-sm text-light-primary tabular-nums">{{ $publication->year }}</dd>
                            </div>
                            <div class="flex flex-col gap-0.5 pb-gutter-xs border-b border-light-outline-variant">
                                <dt class="font-label text-label-sm text-light-on-surface-variant">Jenis Publikasi</dt>
                                <dd class="font-body text-body-md text-light-primary font-semibold">{{ $publication->typeLabel() }}</dd>
                            </div>
                            <div class="flex flex-col gap-0.5 pb-gutter-xs border-b border-light-outline-variant">
                                <dt class="font-label text-label-sm text-light-on-surface-variant">Jumlah Penulis</dt>
                                <dd class="font-mono text-mono-sm text-light-primary tabular-nums">{{ $publication->researchers->count() }} orang</dd>
                            </div>
                            <div class="flex flex-col gap-0.5">
                                <dt class="font-label text-label-sm text-light-on-surface-variant">Tautan</dt>
                                <dd class="font-body text-body-md text-light-primary break-all">
                                    @if ($publication->url)
                                        <a href="{{ $publication->url }}" target="_blank" rel="noopener noreferrer" class="hover:text-light-secondary underline">{{ $publication->url }}</a>
                                    @else
                                        <span class="text-light-on-surface-variant">Belum tersedia</span>
                                    @endif
                                </dd>
                            </div>
                        </dl>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</x-layouts.public>
