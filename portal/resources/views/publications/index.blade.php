<x-layouts.public title="Riset & Publikasi" active="publications">
    @php
        $hasFilters = $filters['q'] !== '' || ($filters['year'] !== '' && $filters['year'] !== 'Semua') || ($filters['type'] !== '' && $filters['type'] !== 'Semua');
    @endphp

    {{-- Tajuk & Kotak Pencarian --}}
    <section class="bg-light-primary text-light-on-primary border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-12 flex flex-col gap-gutter-lg">
            <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs font-label text-label-md text-light-on-primary-container">
                <a href="{{ route('home') }}" class="hover:text-light-on-primary">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-light-on-primary">Riset &amp; Publikasi</span>
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-gutter-lg lg:gap-gutter-xl">
                <div class="flex flex-col gap-gutter-xs max-w-2xl">
                    <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-primary text-balance">
                        Repositori Riset &amp; Publikasi Ilmiah
                    </h1>
                    <p class="font-body text-body-md lg:text-body-lg text-light-on-primary-container text-pretty">
                        Telusuri artikel jurnal, prosiding konferensi, dan buku karya ilmiah sivitas akademika {{ config('portal.name') }}.
                    </p>
                </div>

                <div class="flex items-center gap-gutter-lg self-start lg:self-auto shrink-0 bg-light-primary-container border border-light-on-primary-container/20 rounded-md px-gutter-lg py-gutter-md">
                    <div class="flex flex-col">
                        <span class="font-headline text-headline-md text-light-on-primary tabular-nums">{{ number_format($totalPublications, 0, ',', '.') }}</span>
                        <span class="font-body text-body-sm text-light-on-primary-container">Total Publikasi</span>
                    </div>
                    <div class="w-px h-10 bg-light-on-primary-container/25"></div>
                    <div class="flex flex-col">
                        <span class="font-headline text-headline-md text-light-on-primary tabular-nums">{{ number_format($totalResearchers, 0, ',', '.') }}</span>
                        <span class="font-body text-body-sm text-light-on-primary-container">Dosen Peneliti</span>
                    </div>
                </div>
            </div>

            {{-- Form Pencarian & Filter --}}
            <form method="GET" action="{{ route('publications.index') }}" class="bg-light-surface-container-lowest text-light-on-surface rounded-md lg:rounded-lg p-gutter-md grid grid-cols-2 md:grid-cols-4 lg:grid-cols-12 gap-gutter-md items-end">
                <div class="col-span-2 md:col-span-4 lg:col-span-6">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-light-primary">Pencarian Publikasi</span>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">search</span>
                            <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Cari judul, nama dosen, atau kata kunci..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                        </div>
                    </label>
                </div>

                <div class="col-span-1 lg:col-span-2">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm lg:text-label-md text-light-primary">Tahun Terbit</span>
                        <select name="year" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 lg:px-3 py-2.5 font-body text-body-sm lg:text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                            <option value="">Semua Tahun</option>
                            @foreach ($years as $year)
                                <option value="{{ $year }}" @selected((string) $filters['year'] === (string) $year)>{{ $year }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>

                <div class="col-span-1 lg:col-span-2">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm lg:text-label-md text-light-primary">Jenis Publikasi</span>
                        <select name="type" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 lg:px-3 py-2.5 font-body text-body-sm lg:text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                            <option value="">Semua Jenis</option>
                            @foreach ($types as $value => $label)
                                <option value="{{ $value }}" @selected($filters['type'] === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>

                <div class="col-span-2 md:col-span-4 lg:col-span-2 flex gap-gutter-xs">
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-xs px-4 py-2.5 rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-accent-orange hover:text-light-on-accent-orange transition-colors">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                        <span>Terapkan</span>
                    </button>
                </div>
            </form>
        </div>
    </section>

    {{-- Konten Daftar Publikasi --}}
    <div class="bg-light-surface-container-low">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg py-gutter-lg lg:py-12 flex flex-col gap-gutter-lg">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm lg:gap-gutter-md">
                <p class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant">
                    @if ($publications->total() > 0)
                        Menampilkan <strong class="text-light-primary tabular-nums">{{ $publications->firstItem() }}–{{ $publications->lastItem() }}</strong>
                        dari <strong class="text-light-primary tabular-nums">{{ $publications->total() }}</strong> publikasi ilmiah
                    @else
                        Menampilkan <strong class="text-light-primary tabular-nums">0</strong> publikasi ilmiah
                    @endif
                </p>

                @if ($hasFilters)
                    <a href="{{ route('publications.index') }}" class="inline-flex items-center gap-gutter-xs self-start px-3.5 py-1.5 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container font-label text-label-md transition-colors">
                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">restart_alt</span>
                        <span>Atur Ulang Filter</span>
                    </a>
                @endif
            </div>

            @if ($publications->isNotEmpty())
                <div class="flex flex-col gap-gutter-md">
                    @foreach ($publications as $publication)
                        <x-publication-card :publication="$publication" />
                    @endforeach
                </div>

                <x-pagination :paginator="$publications" label="Navigasi halaman publikasi" />
            @else
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md lg:rounded-lg p-8 lg:p-12 text-center flex flex-col items-center gap-gutter-md">
                    <div class="w-16 h-16 rounded-full bg-light-surface-container flex items-center justify-center text-light-primary">
                        <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">search_off</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs max-w-md">
                        <h2 class="font-headline text-headline-md text-light-primary">Tidak ada publikasi yang cocok</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                            Pencarian Anda tidak menemukan hasil pada kombinasi tahun atau jenis publikasi yang dipilih. Coba kata kunci lebih umum atau atur ulang filter.
                        </p>
                    </div>
                    <a href="{{ route('publications.index') }}" class="inline-flex items-center gap-gutter-xs px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">restart_alt</span>
                        <span>Atur Ulang Pencarian &amp; Filter</span>
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-layouts.public>
