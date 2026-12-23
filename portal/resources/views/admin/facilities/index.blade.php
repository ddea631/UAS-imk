<x-layouts.admin title="Kelola Fasilitas" subtitle="Tambah, ubah, atau hapus fasilitas kampus">
    <x-slot:actions>
        <a href="{{ route('admin.facilities.create') }}" class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-accent-orange hover:text-light-on-accent-orange transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Tambah Fasilitas</span>
        </a>
    </x-slot:actions>

    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col">
        <div class="px-gutter-md lg:px-gutter-lg py-gutter-md border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            <h2 class="font-headline text-title-lg text-light-primary">Daftar Fasilitas</h2>
            <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $facilities->total() }} fasilitas</span>
        </div>

        @if ($facilities->isNotEmpty())
            <div class="hidden lg:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-light-surface-container-low border-b border-light-outline-variant font-label text-label-md text-light-on-surface-variant">
                            <th class="px-gutter-lg py-3">Nama &amp; Deskripsi</th>
                            <th class="px-gutter-lg py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant font-body text-body-sm">
                        @foreach ($facilities as $item)
                            <tr>
                                <td class="px-gutter-lg py-3.5">
                                    <div class="flex items-center gap-gutter-sm">
                                        @if ($item->image_url)
                                            <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-12 h-12 rounded object-cover border border-light-outline-variant shrink-0">
                                        @endif
                                        <div>
                                            <div class="font-semibold text-light-primary">{{ $item->name }}</div>
                                            <div class="text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit($item->description, 140) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-gutter-lg py-3.5 text-right">
                                    <div class="inline-flex items-center gap-gutter-xs">
                                        <a href="{{ route('admin.facilities.edit', $item) }}" class="px-2.5 py-1.5 rounded border border-light-outline-variant text-light-primary hover:bg-light-surface-container font-label text-label-sm transition-colors">Ubah</a>
                                        <x-admin.delete-form :action="route('admin.facilities.destroy', $item)" />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="lg:hidden divide-y divide-light-outline-variant">
                @foreach ($facilities as $item)
                    <article class="p-gutter-md flex flex-col gap-gutter-xs">
                        @if ($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-full h-40 rounded object-cover border border-light-outline-variant">
                        @endif
                        <h3 class="font-title text-title-md text-light-primary">{{ $item->name }}</h3>
                        @if ($item->description)
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $item->description }}</p>
                        @endif
                        <div class="flex items-center gap-gutter-xs pt-gutter-xs border-t border-light-outline-variant">
                            <a href="{{ route('admin.facilities.edit', $item) }}" class="flex-1 text-center px-2.5 py-1.5 rounded border border-light-outline-variant text-light-primary font-label text-label-sm">Ubah</a>
                            <x-admin.delete-form :action="route('admin.facilities.destroy', $item)" class="flex-1 [&>button]:w-full" />
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="px-gutter-md lg:px-gutter-lg py-gutter-md">
                <x-pagination :paginator="$facilities" label="Navigasi halaman fasilitas admin" />
            </div>
        @else
            <div class="p-gutter-lg text-center flex flex-col items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-headline-md text-light-on-surface-variant" aria-hidden="true">apartment</span>
                <p class="font-body text-body-md text-light-on-surface-variant">Belum ada fasilitas yang ditambahkan.</p>
            </div>
        @endif
    </section>
</x-layouts.admin>
