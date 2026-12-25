@php
    $programIcons = ['memory', 'bolt', 'precision_manufacturing', 'engineering', 'biotech', 'analytics'];
@endphp

<x-layouts.public title="Beranda" active="beranda">
    {{-- 1. Hero Section --}}
    <section id="beranda" class="bg-light-primary text-light-on-primary">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
                <span role="status" class="self-start inline-flex items-center px-3 py-1 rounded-full bg-light-secondary text-light-on-secondary">
                    <span class="font-label text-label-sm">Penerimaan Mahasiswa Baru 2027/2028 Dibuka</span>
                </span>

                <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-primary text-balance">
                    {{ $settings->get('hero_title', 'Institut Teknologi untuk Masa Depan Berkelanjutan') }}
                </h1>

                <p class="font-body text-body-md lg:text-body-lg text-light-on-primary-container max-w-prose text-pretty">
                    {{ $settings->get('hero_subtitle', 'Mencetak lulusan unggul dan menghasilkan riset yang bermanfaat bagi masyarakat.') }}
                </p>

                <div class="hidden lg:flex flex-wrap items-center gap-gutter-md pt-gutter-xs">
                    <a href="#prodi" class="inline-flex items-center justify-center gap-gutter-sm px-5 py-3 rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-accent-orange hover:text-light-on-accent-orange transition-colors">
                        <span>Jelajahi Program Studi</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                    <a href="{{ route('publications.index') }}" class="inline-flex items-center justify-center gap-gutter-sm px-5 py-3 rounded border border-light-on-primary-container bg-light-primary-container text-light-on-primary font-label text-label-lg hover:bg-light-primary transition-colors">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu_book</span>
                        <span>Telusuri Riset & Publikasi</span>
                    </a>
                </div>

                <div class="rounded-lg overflow-hidden border border-light-on-primary-container/20 bg-light-primary-container lg:hidden">
                    <img src="{{ config('portal.hero_image') }}" alt="Gedung utama kampus {{ config('portal.name') }}" class="w-full h-48 lg:h-[420px] object-cover">
                </div>

                <div class="flex flex-col lg:hidden gap-gutter-sm">
                    <a href="#prodi" class="w-full inline-flex items-center justify-center gap-gutter-sm px-5 py-3 rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-accent-orange hover:text-light-on-accent-orange transition-colors">
                        <span>Jelajahi Program Studi</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                    <a href="{{ route('publications.index') }}" class="w-full inline-flex items-center justify-center gap-gutter-sm px-5 py-3 rounded border border-light-on-primary-container bg-light-primary-container text-light-on-primary font-label text-label-lg hover:bg-light-primary transition-colors">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu_book</span>
                        <span>Telusuri Riset & Publikasi</span>
                    </a>
                </div>

                <div class="grid grid-cols-3 gap-gutter-sm lg:gap-gutter-lg pt-gutter-md lg:pt-gutter-lg border-t border-light-on-primary-container/25">
                    <div class="flex flex-col">
                        <span class="font-headline text-title-lg lg:text-headline-md text-light-on-primary tabular-nums">{{ $stats['programs'] }}</span>
                        <span class="font-body text-body-sm text-light-on-primary-container">Program Studi</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-headline text-title-lg lg:text-headline-md text-light-on-primary tabular-nums">{{ number_format($stats['publications'], 0, ',', '.') }}</span>
                        <span class="font-body text-body-sm text-light-on-primary-container">Publikasi Ilmiah</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-headline text-title-lg lg:text-headline-md text-light-on-primary tabular-nums">{{ $stats['researchers'] }}</span>
                        <span class="font-body text-body-sm text-light-on-primary-container">Dosen Peneliti</span>
                    </div>
                </div>
            </div>

            <div class="hidden lg:block lg:col-span-6">
                <div class="rounded-lg overflow-hidden border border-light-on-primary-container/20 bg-light-primary-container">
                    <img src="{{ config('portal.hero_image') }}" alt="Gedung utama kampus {{ config('portal.name') }}" class="w-full h-[420px] object-cover">
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Sambutan Rektor --}}
    <section class="bg-light-surface px-gutter-md lg:px-gutter-lg py-12 lg:py-section border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="hidden lg:block lg:col-span-4">
                <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container-low">
                    <img src="{{ config('portal.rector_image') }}" alt="Potret {{ config('portal.rector_name') }}, Rektor {{ config('portal.name') }}" class="w-full aspect-square object-cover">
                </div>
            </div>

            <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                <span class="font-label text-label-md text-light-secondary uppercase tracking-wide">Sambutan Rektor</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary text-balance">
                    Mencetak Insinyur dan Peneliti yang Berdampak Nyata
                </h2>

                <div class="flex items-center gap-gutter-md lg:hidden">
                    <img src="{{ config('portal.rector_image') }}" alt="Potret {{ config('portal.rector_name') }}, Rektor {{ config('portal.name') }}" class="w-20 h-20 rounded-md object-cover border border-light-outline-variant shrink-0">
                    <div class="flex flex-col">
                        <span class="font-title text-title-md text-light-primary">{{ config('portal.rector_name') }}</span>
                        <span class="font-body text-body-md text-light-on-surface-variant">Rektor {{ config('portal.name') }}</span>
                    </div>
                </div>

                <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                    “{{ $settings->get('rector_welcome', 'Selamat datang di portal resmi Institut Teknologi.') }}”
                </p>

                <div class="hidden lg:flex pt-gutter-sm items-center gap-gutter-md">
                    <div class="flex flex-col">
                        <span class="font-title text-title-md text-light-primary">{{ config('portal.rector_name') }}</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">Rektor {{ config('portal.name') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Berita Terbaru & Pengumuman --}}
    <section id="berita" class="bg-light-surface-container-low px-gutter-md lg:px-gutter-lg py-12 lg:py-20">
        <div class="max-w-[1240px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl">
            <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                <div class="flex items-end justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-light-secondary uppercase tracking-wide">Kabar Kampus</span>
                        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Berita Terbaru</h2>
                    </div>
                    <a href="{{ route('news.index') }}" class="inline-flex items-center gap-gutter-xs px-3 lg:px-4 py-2 rounded border border-light-outline-variant bg-light-surface text-light-primary font-label text-label-md lg:text-label-lg hover:bg-light-surface-container transition-colors shrink-0">
                        <span>Lihat Semua<span class="hidden sm:inline"> Berita</span></span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>

                @if ($news->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                        @foreach ($news as $item)
                            <x-news-card :news="$item" />
                        @endforeach
                    </div>
                @else
                    <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg text-center">
                        <p class="font-body text-body-md text-light-on-surface-variant">Belum ada berita yang dipublikasikan.</p>
                    </div>
                @endif
            </div>

            <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
                <div class="flex items-center justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-light-secondary uppercase tracking-wide">Papan Informasi</span>
                        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Pengumuman</h2>
                    </div>
                    <a href="{{ route('announcements.index') }}" class="font-label text-label-md text-light-primary underline">Lihat Semua</a>
                </div>

                @if ($announcements->isNotEmpty())
                    <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md divide-y divide-light-outline-variant">
                        @foreach ($announcements as $announcement)
                            <article class="p-gutter-lg flex flex-col gap-gutter-sm">
                                <div class="flex items-center justify-between gap-gutter-sm">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label text-label-md {{ $loop->first ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-surface-container text-light-primary' }}">
                                        Pengumuman
                                    </span>
                                    <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $announcement->published_at?->translatedFormat('d M Y') ?? '-' }}</span>
                                </div>
                                <h3 class="font-title text-title-lg text-light-primary">
                                    <a href="{{ route('announcements.show', $announcement) }}" class="hover:text-light-secondary transition-colors">{{ $announcement->title }}</a>
                                </h3>
                                <p class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit(strip_tags($announcement->content), 130) }}</p>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg text-center">
                        <p class="font-body text-body-md text-light-on-surface-variant">Belum ada pengumuman.</p>
                    </div>
                @endif
            </aside>
        </div>
    </section>

    {{-- 4. Visi dan Misi --}}
    <section class="bg-light-surface px-gutter-md lg:px-gutter-lg py-12 lg:py-20 border-t border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-stretch">
            <div class="lg:col-span-5 bg-light-primary text-light-on-primary rounded-md lg:rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col justify-between gap-gutter-lg">
                <div class="flex flex-col gap-gutter-md">
                    <span class="font-label text-label-md text-light-secondary-container uppercase tracking-wide">Arah Institusi</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-primary">Visi Kami</h2>
                    <p class="font-body text-body-lg text-light-on-primary-container text-pretty">
                        {{ $settings->get('vision', 'Menjadi institut teknologi yang unggul dan berdaya saing global.') }}
                    </p>
                </div>
                <div class="pt-gutter-md border-t border-light-on-primary-container/25 flex items-center gap-gutter-sm text-light-on-primary-container">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">verified</span>
                    <span class="font-label text-label-md">Terakreditasi Unggul · BAN-PT &amp; IABEE</span>
                </div>
            </div>

            <div class="lg:col-span-7 bg-light-surface-container-low border border-light-outline-variant rounded-md lg:rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-secondary uppercase tracking-wide">Mandat Akademik</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Misi Institusi</h2>
                </div>

                @if ($missions->isNotEmpty())
                    <ul class="flex flex-col gap-gutter-md pt-gutter-xs">
                        @foreach ($missions as $mission)
                            <li class="flex items-start gap-gutter-sm lg:gap-gutter-md">
                                <span class="w-6 h-6 lg:w-8 lg:h-8 rounded-full bg-light-secondary text-light-on-secondary flex items-center justify-center shrink-0 font-mono text-mono-sm">{{ $loop->iteration }}</span>
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $mission }}</p>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="font-body text-body-md text-light-on-surface-variant">Misi institusi belum diisi.</p>
                @endif
            </div>
        </div>
    </section>

    {{-- 5. Program Studi --}}
    <section id="prodi" class="bg-light-surface-container-low px-gutter-md lg:px-gutter-lg py-12 lg:py-20">
        <div class="max-w-[1240px] mx-auto flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-secondary uppercase tracking-wide">Pendidikan Tinggi</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Program Studi Unggulan</h2>
                </div>
                <p class="font-body text-body-md text-light-on-surface-variant max-w-md lg:text-right">
                    Program studi yang mempersiapkan lulusan unggul untuk jenjang Sarjana (S1) dan Magister (S2).
                </p>
            </div>

            @if ($studyPrograms->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                    @foreach ($studyPrograms as $program)
                        @php $icon = $programIcons[$loop->index % count($programIcons)]; @endphp
                        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex flex-col justify-between gap-gutter-md h-full">
                            <div class="flex flex-col gap-gutter-sm">
                                <div class="flex items-center justify-between gap-gutter-sm">
                                    <span class="material-symbols-outlined text-headline-md text-light-secondary" aria-hidden="true">{{ $icon }}</span>
                                    <span class="px-2.5 py-0.5 rounded-full bg-light-surface-container text-light-primary font-label text-label-md">Jenjang {{ $program->level }}</span>
                                </div>
                                <h3 class="font-title text-title-lg text-light-primary">{{ $program->name }}</h3>
                                <p class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant">{{ $program->description }}</p>
                            </div>
                            <span class="font-mono text-mono-sm text-light-on-surface-variant">Program {{ $program->level }}</span>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="font-body text-body-md text-light-on-surface-variant">Belum ada program studi.</p>
            @endif
        </div>
    </section>

    {{-- 6. Fasilitas Kampus --}}
    <section id="fasilitas" class="bg-light-surface px-gutter-md lg:px-gutter-lg py-12 lg:py-20 border-t border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-secondary uppercase tracking-wide">Ekosistem Riset</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Fasilitas &amp; Laboratorium</h2>
            </div>

            @if ($facilities->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($facilities as $facility)
                        @php
                            $facilityImages = ['/images/facility_library.jpg', '/images/facility_workshop.jpg', '/images/facility_lab_ai.jpg'];
                            $image = $facility->image_url ?: $facilityImages[$facility->id % count($facilityImages)];
                        @endphp
                        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col h-full">
                            <img src="{{ $image }}" alt="{{ $facility->name }}" loading="lazy" class="w-full h-44 lg:h-52 object-cover">
                            <div class="p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-xs">
                                <h3 class="font-title text-title-md lg:text-title-lg text-light-primary">{{ $facility->name }}</h3>
                                <p class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant">{{ $facility->description }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="font-body text-body-md text-light-on-surface-variant">Belum ada data fasilitas.</p>
            @endif
        </div>
    </section>
</x-layouts.public>
