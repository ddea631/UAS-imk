<x-layouts.admin title="Kelola Dosen Peneliti" subtitle="Tambah, ubah, atau hapus profil dosen peneliti">
    <x-slot:actions>
        <a href="{{ route('admin.researchers.create') }}" class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-accent-orange hover:text-light-on-accent-orange transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Tambah Dosen</span>
        </a>
    </x-slot:actions>

    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col">
        <div class="px-gutter-md lg:px-gutter-lg py-gutter-md border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            <h2 class="font-headline text-title-lg text-light-primary">Daftar Dosen Peneliti</h2>
            <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $researchers->total() }} dosen</span>
        </div>

        @if ($researchers->isNotEmpty())
            <div class="hidden lg:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-light-surface-container-low border-b border-light-outline-variant font-label text-label-md text-light-on-surface-variant">
                            <th class="px-gutter-lg py-3">Nama &amp; NIDN</th>
                            <th class="px-gutter-md py-3">Program Studi</th>
                            <th class="px-gutter-md py-3">Bidang Keahlian</th>
                            <th class="px-gutter-md py-3">Publikasi</th>
                            <th class="px-gutter-lg py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant font-body text-body-sm">
                        @foreach ($researchers as $item)
                            <tr>
                                <td class="px-gutter-lg py-3.5">
                                    <div class="flex items-center gap-gutter-sm">
                                        @if ($item->photo_url)
                                            <img src="{{ $item->photo_url }}" alt="{{ $item->name }}" class="w-10 h-10 rounded-full object-cover border border-light-outline-variant shrink-0">
                                        @endif
                                        <div>
                                            <div class="font-semibold text-light-primary">{{ $item->name }}</div>
                                            <div class="font-mono text-mono-sm text-light-on-surface-variant">{{ $item->nidn ?: 'NIDN belum diisi' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-gutter-md py-3.5 text-light-on-surface-variant">{{ $item->studyProgram?->name ?? '-' }}</td>
                                <td class="px-gutter-md py-3.5 text-light-on-surface-variant">{{ $item->expertise ?: '-' }}</td>
                                <td class="px-gutter-md py-3.5 font-mono text-mono-sm tabular-nums">{{ $item->publications_count }}</td>
                                <td class="px-gutter-lg py-3.5 text-right">
                                    <div class="inline-flex items-center gap-gutter-xs">
                                        <a href="{{ route('admin.researchers.edit', $item) }}" class="px-2.5 py-1.5 rounded border border-light-outline-variant text-light-primary hover:bg-light-surface-container font-label text-label-sm transition-colors">Ubah</a>
                                        <x-admin.delete-form :action="route('admin.researchers.destroy', $item)" />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="lg:hidden divide-y divide-light-outline-variant">
                @foreach ($researchers as $item)
                    <article class="p-gutter-md flex flex-col gap-gutter-xs">
                        <div class="flex items-start justify-between gap-gutter-sm">
                            <div class="flex items-center gap-gutter-sm min-w-0">
                                @if ($item->photo_url)
                                    <img src="{{ $item->photo_url }}" alt="{{ $item->name }}" class="w-10 h-10 rounded-full object-cover border border-light-outline-variant shrink-0">
                                @endif
                                <div class="min-w-0">
                                    <h3 class="font-title text-title-md text-light-primary">{{ $item->name }}</h3>
                                    <span class="font-mono text-mono-sm text-light-on-surface-variant">{{ $item->nidn ?: 'NIDN belum diisi' }}</span>
                                </div>
                            </div>
                            <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums shrink-0">{{ $item->publications_count }} publikasi</span>
                        </div>
                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $item->studyProgram?->name ?? 'Tanpa program studi' }} &middot; {{ $item->expertise ?: 'Bidang keahlian belum diisi' }}</p>
                        <div class="flex items-center gap-gutter-xs pt-gutter-xs border-t border-light-outline-variant">
                            <a href="{{ route('admin.researchers.edit', $item) }}" class="flex-1 text-center px-2.5 py-1.5 rounded border border-light-outline-variant text-light-primary font-label text-label-sm">Ubah</a>
                            <x-admin.delete-form :action="route('admin.researchers.destroy', $item)" class="flex-1 [&>button]:w-full" />
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="px-gutter-md lg:px-gutter-lg py-gutter-md">
                <x-pagination :paginator="$researchers" label="Navigasi halaman dosen admin" />
            </div>
        @else
            <div class="p-gutter-lg text-center flex flex-col items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-headline-md text-light-on-surface-variant" aria-hidden="true">groups</span>
                <p class="font-body text-body-md text-light-on-surface-variant">Belum ada dosen peneliti yang ditambahkan.</p>
            </div>
        @endif
    </section>
</x-layouts.admin>
