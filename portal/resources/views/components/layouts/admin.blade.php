@props(['title', 'subtitle' => null])

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title }} — Admin {{ config('portal.name') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Chivo:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@500&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-light-surface-container-low text-light-on-surface font-body antialiased">
        @php
            $navItems = [
                ['route' => 'admin.dashboard', 'label' => 'Dasbor', 'icon' => 'dashboard', 'active' => request()->routeIs('admin.dashboard')],
                ['route' => 'admin.news.index', 'label' => 'Berita', 'icon' => 'newspaper', 'active' => request()->routeIs('admin.news.*')],
                ['route' => 'admin.announcements.index', 'label' => 'Pengumuman', 'icon' => 'campaign', 'active' => request()->routeIs('admin.announcements.*')],
                ['route' => 'admin.publications.index', 'label' => 'Publikasi', 'icon' => 'menu_book', 'active' => request()->routeIs('admin.publications.*')],
                ['route' => 'admin.researchers.index', 'label' => 'Dosen Peneliti', 'icon' => 'groups', 'active' => request()->routeIs('admin.researchers.*')],
                ['route' => 'admin.study-programs.index', 'label' => 'Program Studi', 'icon' => 'school', 'active' => request()->routeIs('admin.study-programs.*')],
                ['route' => 'admin.facilities.index', 'label' => 'Fasilitas', 'icon' => 'apartment', 'active' => request()->routeIs('admin.facilities.*')],
                ['route' => 'admin.settings.edit', 'label' => 'Teks Beranda', 'icon' => 'tune', 'active' => request()->routeIs('admin.settings.*')],
            ];

            $userName = auth()->user()?->name ?? 'Admin';
            $initials = strtoupper(substr($userName, 0, 2));
        @endphp

        <div class="min-h-screen lg:flex" x-data="{ mobileOpen: false }" @keydown.escape.window="mobileOpen = false">
            <aside class="hidden lg:flex lg:flex-col lg:justify-between w-64 shrink-0 sticky top-0 h-screen overflow-y-auto bg-light-primary text-light-on-primary">
                <div class="flex flex-col">
                    <div class="px-gutter-lg h-20 flex items-center gap-gutter-sm border-b border-light-on-primary-container/20">
                        <div class="w-9 h-9 rounded bg-light-secondary text-light-on-secondary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">admin_panel_settings</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-headline text-title-md text-light-on-primary leading-tight">Admin ITN</span>
                            <span class="font-label text-label-sm text-light-on-primary-container">Portal Akademik</span>
                        </div>
                    </div>

                    <nav aria-label="Menu admin" class="p-gutter-md flex flex-col gap-gutter-xs">
                        @foreach ($navItems as $item)
                            <a href="{{ route($item['route']) }}"
                                @if ($item['active']) aria-current="page" @endif
                                class="flex items-center gap-gutter-sm px-3.5 py-2.5 rounded font-label text-label-lg transition-colors {{ $item['active'] ? 'bg-light-secondary text-light-on-secondary' : 'text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary' }}">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $item['icon'] }}</span>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </nav>
                </div>

                <div class="p-gutter-md border-t border-light-on-primary-container/20 flex flex-col gap-gutter-sm">
                    <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm px-3.5 py-2 rounded text-light-on-primary-container hover:text-light-on-primary font-label text-label-md transition-colors">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                        <span>Lihat Portal Publik</span>
                    </a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-gutter-sm px-3.5 py-2 rounded text-light-on-primary-container hover:text-light-on-primary font-label text-label-md transition-colors">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </aside>

            <div class="flex-1 flex flex-col min-w-0">
                <header class="lg:hidden sticky top-0 z-30 bg-light-primary text-light-on-primary border-b border-light-on-primary-container/20">
                    <div class="px-gutter-md h-16 flex items-center justify-between gap-gutter-sm">
                        <div class="flex items-center gap-gutter-sm min-w-0">
                            <div class="w-9 h-9 rounded bg-light-secondary text-light-on-secondary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">admin_panel_settings</span>
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="font-headline text-title-md text-light-on-primary leading-tight truncate">Admin ITN</span>
                                <span class="font-label text-label-sm text-light-on-primary-container truncate">{{ $title }}</span>
                            </div>
                        </div>

                        <button type="button" @click="mobileOpen = ! mobileOpen" :aria-expanded="mobileOpen.toString()" aria-controls="admin-mobile-nav" aria-label="Buka menu admin" class="inline-flex items-center justify-center w-10 h-10 rounded border border-light-on-primary-container/30 bg-light-primary-container text-light-on-primary shrink-0">
                            <span class="material-symbols-outlined text-title-lg" x-show="! mobileOpen" aria-hidden="true">menu</span>
                            <span class="material-symbols-outlined text-title-lg" x-show="mobileOpen" x-cloak aria-hidden="true">close</span>
                        </button>
                    </div>

                    <nav id="admin-mobile-nav" x-show="mobileOpen" x-cloak x-transition.origin.top aria-label="Navigasi admin seluler" class="bg-light-primary-container px-gutter-md py-gutter-md flex flex-col gap-gutter-xs border-t border-light-on-primary-container/20">
                        @foreach ($navItems as $item)
                            <a href="{{ route($item['route']) }}"
                                @if ($item['active']) aria-current="page" @endif
                                class="flex items-center gap-gutter-sm px-3 py-2.5 rounded font-label text-label-lg {{ $item['active'] ? 'bg-light-secondary text-light-on-secondary' : 'text-light-on-primary hover:bg-light-primary' }}">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $item['icon'] }}</span>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                        <a href="{{ route('home') }}" class="mt-gutter-xs flex items-center gap-gutter-sm px-3 py-2.5 rounded border border-light-on-primary-container/30 text-light-on-primary-container font-label text-label-md">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                            <span>Lihat Portal Publik</span>
                        </a>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center justify-center gap-gutter-sm px-3 py-2.5 rounded border border-light-on-primary-container/30 text-light-on-primary-container font-label text-label-md">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </nav>
                </header>

                <header class="bg-light-surface border-b border-light-outline-variant px-gutter-md lg:px-gutter-xl py-gutter-md lg:py-0 lg:h-20 flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-md">
                    <div class="flex flex-col min-w-0">
                        <h1 class="font-headline text-headline-lg-mobile lg:text-headline-md text-light-primary text-balance">{{ $title }}</h1>
                        @if ($subtitle)
                            <span class="font-body text-body-sm text-light-on-surface-variant">{{ $subtitle }}</span>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-gutter-sm lg:gap-gutter-md">
                        @isset($actions)
                            {{ $actions }}
                        @endisset

                        <div class="hidden xl:flex items-center gap-gutter-sm pl-gutter-md border-l border-light-outline-variant">
                            <div class="w-9 h-9 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center font-label text-label-md">{{ $initials }}</div>
                            <div class="flex flex-col">
                                <span class="font-label text-label-md text-light-primary">{{ $userName }}</span>
                                <span class="font-body text-body-sm text-light-on-surface-variant">Pengelola Portal</span>
                            </div>
                        </div>
                    </div>
                </header>

                <main class="flex-1 p-gutter-md lg:p-gutter-xl flex flex-col gap-gutter-lg lg:gap-gutter-xl">
                    @if (session('success'))
                        <div role="status" class="flex items-start gap-gutter-sm rounded-md border border-light-secondary/30 bg-light-secondary-container px-gutter-md py-gutter-md text-light-on-secondary-container">
                            <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">check_circle</span>
                            <p class="font-body text-body-md">{{ session('success') }}</p>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div role="alert" class="flex items-start gap-gutter-sm rounded-md border border-light-error/30 bg-light-error-container px-gutter-md py-gutter-md text-light-on-error-container">
                            <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">error</span>
                            <p class="font-body text-body-md">Periksa kembali isian formulir. Beberapa data belum valid.</p>
                        </div>
                    @endif

                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
