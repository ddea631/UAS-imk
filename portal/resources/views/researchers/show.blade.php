<x-layouts.public :title="$researcher->name" active="publications">
    @php
        $photo = $researcher->photo_url ?: 'https://i.pravatar.cc/400?u=researcher-'.$researcher->id;
    @endphp

    {{-- Tajuk Profil Dosen --}}
    <section class="bg-light-primary text-light-on-primary">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-12 flex flex-col gap-gutter-md lg:gap-gutter-lg">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-xs font-label text-label-md text-light-on-primary-container">
                <a href="{{ route('home') }}" class="hover:text-light-on-primary">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('publications.index') }}" class="hover:text-light-on-primary">Riset &amp; Publikasi</a>
                <span aria-hidden="true">/</span>
                <span class="text-light-on-primary">Profil Dosen Peneliti</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
                <div class="lg:col-span-3">
                    <img src="{{ $photo }}" alt="Potret {{ $researcher->name }}" class="w-36 h-36 sm:w-56 sm:h-56 rounded-lg object-cover border-2 border-light-on-primary-container/30">
                </div>

                <div class="lg:col-span-9 flex flex-col gap-gutter-md">
                    <div class="flex flex-wrap items-center gap-gutter-sm">
                        @if ($researcher->studyProgram)
                            <a href="{{ route('publications.index') }}" class="px-3 py-1 rounded-full bg-light-secondary text-light-on-secondary font-label text-label-sm">{{ $researcher->studyProgram->name }}</a>
                        @endif
                        @if ($researcher->nidn)
                            <span class="font-mono text-mono-sm text-light-on-primary-container">NIDN: {{ $researcher->nidn }}</span>
                        @endif
                    </div>

                    <h1 class="font-display text-headline-lg-mobile lg:text-display-lg text-light-on-primary">
                        {{ $researcher->name }}
                    </h1>

                    <p class="font-body text-body-md lg:text-body-lg text-light-on-primary-container">
                        @if ($researcher->studyProgram)
                            Program Studi {{ $researcher->studyProgram->name }} ({{ $researcher->studyProgram->level }})
                        @else
                            Dosen Peneliti {{ config('portal.name') }}
                        @endif
                        @if ($researcher->expertise)
                            · {{ $researcher->expertise }}
                        @endif
                    </p>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-gutter-md pt-gutter-md border-t border-light-on-primary-container/25">
                        <div class="flex flex-col">
                            <span class="font-headline text-headline-md text-light-on-primary tabular-nums">{{ $counts['total'] }}</span>
                            <span class="font-body text-body-sm text-light-on-primary-container">Total Publikasi</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-headline text-headline-md text-light-on-primary tabular-nums">{{ $counts['jurnal'] }}</span>
                            <span class="font-body text-body-sm text-light-on-primary-container">Jurnal</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-headline text-headline-md text-light-on-primary tabular-nums">{{ $counts['prosiding'] }}</span>
                            <span class="font-body text-body-sm text-light-on-primary-container">Prosiding</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-headline text-headline-md text-light-on-primary tabular-nums">{{ $counts['buku'] }}</span>
                            <span class="font-body text-body-sm text-light-on-primary-container">Buku</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Konten Profil & Daftar Publikasi --}}
    <div class="bg-light-surface-container-low">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg py-gutter-lg lg:py-12 grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
            <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md lg:rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-title-lg text-light-primary">Bidang Keahlian</h2>
                    <div class="flex flex-wrap gap-gutter-xs">
                        @forelse ($expertise as $item)
                            <span class="px-3 py-1 rounded-full bg-light-surface-container text-light-primary font-label text-label-sm">{{ $item }}</span>
                        @empty
                            <span class="font-body text-body-sm text-light-on-surface-variant">Belum ada data keahlian.</span>
                        @endforelse
                    </div>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                        @if ($researcher->studyProgram)
                            Dosen peneliti pada Program Studi {{ $researcher->studyProgram->name }} {{ config('portal.name') }}
                        @else
                            Dosen peneliti {{ config('portal.name') }}
                        @endif
                        @if ($researcher->expertise)
                            dengan fokus keahlian {{ $researcher->expertise }}.
                        @endif
                    </p>
                </div>

                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md lg:rounded-lg p-gutter-lg flex flex-col gap-gutter-sm">
                    <h2 class="font-headline text-title-lg text-light-primary">Informasi Akademik</h2>
                    @if ($researcher->nidn)
                        <div class="flex items-center justify-between gap-gutter-sm py-gutter-xs border-b border-light-outline-variant">
                            <span class="font-label text-label-md text-light-on-surface-variant">NIDN</span>
                            <span class="font-mono text-mono-sm text-light-primary">{{ $researcher->nidn }}</span>
                        </div>
                    @endif
                    @if ($researcher->studyProgram)
                        <div class="flex items-center justify-between gap-gutter-sm py-gutter-xs border-b border-light-outline-variant">
                            <span class="font-label text-label-md text-light-on-surface-variant">Program Studi</span>
                            <span class="font-body text-body-sm text-light-primary text-right">{{ $researcher->studyProgram->name }}</span>
                        </div>
                    @endif
                    <a href="{{ route('publications.index') }}" class="inline-flex items-center justify-between px-3 py-2 rounded bg-light-surface-container-low border border-light-outline-variant hover:border-light-primary font-label text-label-md text-light-primary transition-colors">
                        <span>Lihat Semua Publikasi</span>
                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </aside>

            <section class="lg:col-span-8 flex flex-col gap-gutter-md">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm">
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-md text-light-primary">Daftar Publikasi Peneliti</h2>
                    <span class="font-mono text-mono-sm text-light-on-surface-variant">Menampilkan {{ $publications->count() }} publikasi</span>
                </div>

                @if ($publications->isNotEmpty())
                    <div class="flex flex-col gap-gutter-md">
                        @foreach ($publications as $publication)
                            @php $keywords = collect($publication->keywordList()); @endphp
                            <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-xs hover:border-light-primary transition-colors">
                                <div class="flex items-center justify-between gap-gutter-sm">
                                    <span class="px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $publication->type === 'jurnal' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-surface-container text-light-primary' }}">{{ $publication->typeLabel() }}</span>
                                    <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $publication->year }}</span>
                                </div>
                                <h3 class="font-title text-title-md lg:text-title-lg text-light-primary text-balance">
                                    <a href="{{ route('publications.show', $publication) }}" class="hover:text-light-secondary transition-colors">{{ $publication->title }}</a>
                                </h3>
                                <p class="font-body text-body-sm text-light-on-surface-variant">
                                    @if ($publication->researchers->isNotEmpty())
                                        {{ $publication->researchers->pluck('name')->join(', ') }}
                                    @endif
                                    @if ($keywords->isNotEmpty())
                                        · {{ $keywords->join(', ') }}
                                    @endif
                                </p>
                                <a href="{{ route('publications.show', $publication) }}" class="pt-gutter-xs inline-flex items-center gap-gutter-xs font-label text-label-md text-light-secondary hover:text-light-primary transition-colors">
                                    <span>Lihat Detail Publikasi</span>
                                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_forward</span>
                                </a>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-8 lg:p-12 text-center flex flex-col items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-headline-lg text-light-on-surface-variant" aria-hidden="true">menu_book</span>
                        <h3 class="font-title text-title-lg text-light-primary">Belum ada publikasi</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant max-w-md text-pretty">
                            Publikasi ilmiah untuk dosen peneliti ini belum tercatat di repositori.
                        </p>
                        <a href="{{ route('publications.index') }}" class="mt-gutter-xs inline-flex items-center gap-gutter-xs px-4 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-primary-container transition-colors">
                            Lihat Semua Publikasi
                        </a>
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-layouts.public>
