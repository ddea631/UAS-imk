<x-layouts.admin title="Kelola Berita" subtitle="Tambah, ubah, atau hapus berita kampus">
    <x-slot:actions>
        <a href="{{ route('admin.news.create') }}" class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-accent-orange hover:text-light-on-accent-orange transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Tambah Berita</span>
        </a>
    </x-slot:actions>

    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col">
        <div class="px-gutter-md lg:px-gutter-lg py-gutter-md border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            <h2 class="font-headline text-title-lg text-light-primary">Daftar Berita</h2>
            <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $news->total() }} berita</span>
        </div>

        @if ($news->isNotEmpty())
            <div class="hidden lg:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-light-surface-container-low border-b border-light-outline-variant font-label text-label-md text-light-on-surface-variant">
                            <th class="px-gutter-lg py-3">Judul</th>
                            <th class="px-gutter-md py-3">Tanggal Terbit</th>
                            <th class="px-gutter-lg py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant font-body text-body-sm">
                        @foreach ($news as $item)
                            <tr>
                                <td class="px-gutter-lg py-3.5">
                                    <div class="font-semibold text-light-primary">{{ $item->title }}</div>
                                    <div class="font-mono text-mono-sm text-light-on-surface-variant">{{ $item->slug }}</div>
                                </td>
                                <td class="px-gutter-md py-3.5 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">
                                    {{ $item->published_at?->translatedFormat('d M Y, H:i') ?? 'Belum dijadwalkan' }}
                                </td>
                                <td class="px-gutter-lg py-3.5 text-right">
                                    <div class="inline-flex items-center gap-gutter-xs">
                                        <a href="{{ route('admin.news.edit', $item) }}" class="px-2.5 py-1.5 rounded border border-light-outline-variant text-light-primary hover:bg-light-surface-container font-label text-label-sm transition-colors">Ubah</a>
                                        <x-admin.delete-form :action="route('admin.news.destroy', $item)" />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="lg:hidden divide-y divide-light-outline-variant">
                @foreach ($news as $item)
                    <article class="p-gutter-md flex flex-col gap-gutter-xs">
                        <div class="flex items-center justify-between gap-gutter-sm">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Berita</span>
                            <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $item->published_at?->translatedFormat('d M Y') ?? '-' }}</span>
                        </div>
                        <h3 class="font-title text-title-md text-light-primary">{{ $item->title }}</h3>
                        <p class="font-mono text-mono-sm text-light-on-surface-variant break-all">{{ $item->slug }}</p>
                        <div class="flex items-center gap-gutter-xs pt-gutter-xs border-t border-light-outline-variant">
                            <a href="{{ route('admin.news.edit', $item) }}" class="flex-1 text-center px-2.5 py-1.5 rounded border border-light-outline-variant text-light-primary font-label text-label-sm">Ubah</a>
                            <x-admin.delete-form :action="route('admin.news.destroy', $item)" class="flex-1 [&>button]:w-full" />
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="px-gutter-md lg:px-gutter-lg py-gutter-md">
                <x-pagination :paginator="$news" label="Navigasi halaman berita admin" />
            </div>
        @else
            <div class="p-gutter-lg text-center flex flex-col items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-headline-md text-light-on-surface-variant" aria-hidden="true">newspaper</span>
                <p class="font-body text-body-md text-light-on-surface-variant">Belum ada berita yang ditambahkan.</p>
            </div>
        @endif
    </section>
</x-layouts.admin>
