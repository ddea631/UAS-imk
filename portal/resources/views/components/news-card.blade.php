@props(['news'])

@php
    $newsImages = ['/images/news_robotics.jpg', '/images/news_solar.jpg', '/images/news_symposium.jpg'];
    $image = $news->image_url ?: $newsImages[$news->id % count($newsImages)];
@endphp

<a href="{{ route('news.show', $news) }}" class="group bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col h-full hover:border-light-primary transition-colors">
    <img src="{{ $image }}" alt="{{ $news->title }}" loading="lazy" class="w-full h-44 lg:h-48 object-cover">
    <div class="p-gutter-lg flex flex-col flex-1 justify-between gap-gutter-sm">
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-secondary">
                {{ $news->published_at?->translatedFormat('d M Y') ?? '-' }}
            </span>
            <h3 class="font-title text-title-lg text-light-primary group-hover:text-light-secondary transition-colors text-balance">
                {{ $news->title }}
            </h3>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                {{ \Illuminate\Support\Str::limit(strip_tags($news->content), 140) }}
            </p>
        </div>
        <span class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-primary pt-gutter-xs">
            <span>Baca Selengkapnya</span>
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_forward</span>
        </span>
    </div>
</a>
