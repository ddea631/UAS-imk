@props(['active' => ''])

@php
    $desktopLinks = [
        ['key' => 'beranda', 'label' => 'Beranda', 'href' => route('home'), 'active' => $active === 'beranda'],
        ['key' => 'news', 'label' => 'Berita', 'href' => route('news.index'), 'active' => $active === 'news'],
        ['key' => 'announcements', 'label' => 'Pengumuman', 'href' => route('announcements.index'), 'active' => $active === 'announcements'],
        ['key' => 'publications', 'label' => 'Riset & Publikasi', 'href' => route('publications.index'), 'active' => $active === 'publications'],
        ['key' => 'prodi', 'label' => 'Program Studi', 'href' => route('home').'#prodi', 'active' => false],
        ['key' => 'fasilitas', 'label' => 'Fasilitas', 'href' => route('home').'#fasilitas', 'active' => false],
    ];
    $isHome = request()->routeIs('home');
@endphp

<header x-data="navbar('{{ $active }}', @js($isHome))" x-ref="header" @keydown.escape.window="open = false" class="sticky top-0 z-30 bg-light-surface border-b border-light-outline-variant">
    <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg h-16 lg:h-20 flex items-center justify-between gap-gutter-sm lg:gap-gutter-lg">
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm shrink-0">
            <div class="w-9 h-9 lg:w-10 lg:h-10 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">school</span>
            </div>
            <div class="flex flex-col">
                <span class="font-headline text-title-md text-light-primary leading-tight hidden sm:block">{{ config('portal.name') }}</span>
                <span class="font-headline text-title-md text-light-primary leading-tight sm:hidden">{{ config('portal.short_name') }}</span>
                <span class="font-label text-label-sm text-light-secondary hidden sm:block">{{ config('portal.tagline') }}</span>
                <span class="font-label text-label-sm text-light-secondary sm:hidden">Portal Akademik</span>
            </div>
        </a>

        <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-gutter-lg">
            @foreach ($desktopLinks as $link)
                <a href="{{ $link['href'] }}"
                    @click="select('{{ $link['key'] }}')"
                    @if ($link['active']) aria-current="page" @endif
                    :aria-current="active === '{{ $link['key'] }}' ? '{{ in_array($link['key'], ['prodi', 'fasilitas'], true) ? 'location' : 'page' }}' : null"
                    class="font-label text-label-lg py-1 transition-colors"
                    :class="active === '{{ $link['key'] }}' ? 'text-light-secondary border-b-2 border-light-secondary' : 'text-light-on-surface-variant hover:text-light-primary'">
                    {{ $link['label'] }}
                </a>
            @endforeach

            <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-gutter-xs px-4 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">admin_panel_settings</span>
                <span>Portal Admin</span>
            </a>
        </nav>

        <button type="button" @click="open = ! open" :aria-expanded="open.toString()" aria-controls="mobile-nav-drawer" aria-label="Buka menu navigasi" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container-low transition-colors">
            <span class="material-symbols-outlined text-title-lg" x-show="! open" aria-hidden="true">menu</span>
            <span class="material-symbols-outlined text-title-lg" x-show="open" x-cloak aria-hidden="true">close</span>
        </button>
    </div>

    <nav id="mobile-nav-drawer" x-show="open" x-cloak x-transition.origin.top aria-label="Menu navigasi seluler" class="lg:hidden border-t border-light-outline-variant bg-light-surface px-gutter-md py-gutter-md flex flex-col gap-gutter-sm">
        @foreach ($desktopLinks as $link)
            <a href="{{ $link['href'] }}" @click="select('{{ $link['key'] }}')"
                @if ($link['active']) aria-current="page" @endif
                :aria-current="active === '{{ $link['key'] }}' ? '{{ in_array($link['key'], ['prodi', 'fasilitas'], true) ? 'location' : 'page' }}' : null"
                class="px-3 py-2 rounded font-label text-label-lg"
                :class="active === '{{ $link['key'] }}' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'text-light-on-surface hover:bg-light-surface-container-low'">
                {{ $link['label'] }}
            </a>
        @endforeach

        <a href="{{ route('login') }}" class="mt-gutter-xs inline-flex items-center justify-center gap-gutter-xs px-4 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">admin_panel_settings</span>
            <span>Portal Admin</span>
        </a>
    </nav>
</header>
