@props(['publication'])

@php
    $keywords = collect($publication->keywordList());
@endphp

<article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-sm hover:border-light-primary transition-colors">
    <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
        <div class="flex flex-wrap items-center gap-gutter-sm">
            <span class="px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">{{ $publication->typeLabel() }}</span>
            <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $publication->year }}</span>
        </div>
        <span class="font-label text-label-sm text-light-on-surface-variant">{{ $publication->researchers->count() }} penulis</span>
    </div>

    <h2 class="font-title text-title-md lg:text-title-lg text-light-primary text-balance">
        <a href="{{ route('publications.show', $publication) }}" class="hover:text-light-secondary transition-colors">
            {{ $publication->title }}
        </a>
    </h2>

    <p class="font-body text-body-md text-light-on-surface-variant">
        Penulis:
        @forelse ($publication->researchers as $researcher)
            <a href="{{ route('researchers.show', $researcher) }}" class="font-semibold text-light-primary hover:text-light-secondary underline">{{ $researcher->name }}</a>@if (! $loop->last), @endif
        @empty
            <span>Belum ada data penulis</span>
        @endforelse
    </p>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
        <div class="flex flex-wrap items-center gap-gutter-xs">
            @foreach ($keywords->take(3) as $keyword)
                <span class="px-2.5 py-0.5 rounded bg-light-surface-container text-light-on-surface-variant font-label text-label-sm">{{ $keyword }}</span>
            @endforeach
        </div>
        <a href="{{ route('publications.show', $publication) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-secondary hover:text-light-primary transition-colors">
            <span>Detail Publikasi</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
        </a>
    </div>
</article>
