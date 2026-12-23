@props(['paginator'])

@php
    $current = $paginator->currentPage();
    $last = $paginator->lastPage();

    $tokens = [];
    if ($last <= 7) {
        $tokens = range(1, $last);
    } else {
        $tokens[] = 1;
        if ($current > 3) {
            $tokens[] = '...';
        }
        for ($i = max(2, $current - 1); $i <= min($last - 1, $current + 1); $i++) {
            $tokens[] = $i;
        }
        if ($current < $last - 2) {
            $tokens[] = '...';
        }
        $tokens[] = $last;
    }
@endphp

<nav aria-label="{{ $label ?? 'Navigasi halaman' }}" class="flex items-center justify-between gap-gutter-md pt-gutter-md border-t border-light-outline-variant">
    <span class="font-body text-body-sm text-light-on-surface-variant">Halaman {{ $current }} dari {{ $last }}</span>

    <div class="flex items-center gap-gutter-xs">
        @if ($paginator->onFirstPage())
            <span aria-disabled="true" class="px-3 py-2 rounded border border-light-outline-variant bg-light-surface-container text-light-on-surface-variant font-label text-label-md opacity-60 cursor-not-allowed">Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="px-3 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-surface-container font-label text-label-md transition-colors">Sebelumnya</a>
        @endif

        <div class="hidden sm:flex items-center gap-gutter-xs">
            @foreach ($tokens as $token)
                @if ($token === '...')
                    <span class="px-2 font-mono text-mono-sm text-light-on-surface-variant">…</span>
                @elseif ($token === $current)
                    <span aria-current="page" class="w-9 h-9 rounded bg-light-primary text-light-on-primary font-mono text-mono-sm flex items-center justify-center">{{ $token }}</span>
                @else
                    <a href="{{ $paginator->url($token) }}" class="w-9 h-9 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container font-mono text-mono-sm flex items-center justify-center transition-colors">{{ $token }}</a>
                @endif
            @endforeach
        </div>

        <span class="sm:hidden px-2 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $current }} / {{ $last }}</span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="px-3 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-surface-container font-label text-label-md transition-colors">Berikutnya</a>
        @else
            <span aria-disabled="true" class="px-3 py-2 rounded border border-light-outline-variant bg-light-surface-container text-light-on-surface-variant font-label text-label-md opacity-60 cursor-not-allowed">Berikutnya</span>
        @endif
    </div>
</nav>
