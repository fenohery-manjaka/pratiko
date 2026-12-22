@props(['post', 'variant' => 'card', 'headingLevel' => 'h3', 'eager' => false])

{{--
    Article dans une liste. Trois tailles :
    - feature : l'article à la une (grande image s'il en a une, grand titre) ;
    - card : une vignette de grille ;
    - row : une ligne de liste, sans image.
    $eager : l'image est en haut de page (chargée tout de suite, en priorité).
--}}
@php
    $hasImage = $variant !== 'row' && $post->cover;
    // L'article à la une prend l'image d'origine (bornée à l'envoi), les vignettes la variante « card ».
    $imageVariant = $variant === 'feature' ? null : 'card';
    $titleClass = match ($variant) {
        'feature' => 'mt-2 text-[1.9375rem] sm:text-[2.625rem] leading-[1.1] tracking-[-0.03em]',
        'row' => 'mt-0.5 text-[1.1875rem] sm:text-[1.3125rem] leading-snug tracking-[-0.015em]',
        default => 'mt-1 text-[1.375rem] leading-tight tracking-[-0.02em]',
    };
@endphp

<article data-post-card @class(['group relative flex h-full flex-col', 'border-b border-rule py-5' => $variant === 'row', 'border-t border-rule pt-5' => $variant === 'card' && ! $hasImage])>
    @if ($hasImage)
        <div class="mb-4 overflow-hidden rounded-panel">
            <img src="{{ $post->cover->url($imageVariant) }}" alt="{{ $post->cover->alt }}"
                 width="{{ $post->cover->variantWidth($imageVariant) }}"
                 height="{{ $post->cover->variantHeight($imageVariant) }}"
                 @if ($variant === 'feature')
                     srcset="{{ $post->cover->url('card') }} {{ $post->cover->variantWidth('card') }}w, {{ $post->cover->url() }} {{ $post->cover->variantWidth() }}w"
                     sizes="(min-width: 48rem) 48rem, 100vw"
                 @endif
                 @if ($eager) fetchpriority="high" @else loading="lazy" @endif decoding="async"
                 class="aspect-[16/9] w-full object-cover">
        </div>
    @endif

    <p class="eyebrow">
        {{ $post->category->name }}
        @if ($post->reading_time)
            <span class="font-normal text-muted"><span aria-hidden="true">·</span> {{ $post->reading_time }} min de lecture</span>
        @endif
    </p>
    <{{ $headingLevel }} class="font-display font-semibold text-balance text-ink {{ $titleClass }}">
        <a href="{{ $post->url() }}" class="after:absolute after:inset-0 group-hover:text-accent">{{ $post->title }}</a>
    </{{ $headingLevel }}>
    @if ($post->excerpt && $variant !== 'row')
        <p @class(['text-muted', 'mt-3 max-w-[34em] text-[1.0625rem] sm:text-[1.1875rem] leading-relaxed' => $variant === 'feature', 'mt-2' => $variant === 'card'])>{{ $post->excerpt }}</p>
    @endif
    @if ($variant === 'feature')
        <span class="link-arrow mt-2" aria-hidden="true">Lire le guide <x-site.arrow /></span>
    @endif
</article>
