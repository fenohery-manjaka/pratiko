<x-layouts.site :seo="$seo">
    @if ($preview)
        <div class="border-b border-rule bg-warn-soft px-4 py-2.5 text-center text-[0.9375rem] font-semibold text-warn">
            Aperçu {{ $post->isPublished() ? 'de l\'article publié' : 'du brouillon' }} : cette page n'est pas indexée.
        </div>
    @endif

    <article class="site-reading pt-5 pb-20 sm:pt-10 sm:pb-24">
        <header>
            <p class="eyebrow">
                <a href="{{ $post->category->url() }}" class="inline-flex min-h-11 items-center hover:underline hover:underline-offset-4">{{ $post->category->name }}</a>
            </p>
            <h1 class="title-lg mt-1">{{ $post->title }}</h1>
            @if ($post->excerpt)
                <p class="lead mt-4">{{ $post->excerpt }}</p>
            @endif

            <p class="mt-6 flex flex-wrap items-center gap-x-2.5 gap-y-1 text-[0.9375rem] text-muted">
                <span>Par
                    @if ($post->author->slug)
                        <a href="{{ route('authors.show', $post->author) }}" class="link-accent">{{ $post->author->name }}</a>
                    @else
                        <span class="font-semibold text-ink">{{ $post->author->name }}</span>
                    @endif
                </span>
                @if ($date = $post->contentDate())
                    <span aria-hidden="true">·</span>
                    <span>Mis à jour le <time datetime="{{ $date->toDateString() }}">{{ $date->translatedFormat('j F Y') }}</time></span>
                @endif
                <span aria-hidden="true">·</span>
                <span>{{ $post->reading_time }} min de lecture</span>
                @if ($tool)
                    <span aria-hidden="true">·</span>
                    <span>Outil : <a href="{{ route('tools.show', $tool) }}" class="link-accent">{{ $tool->name }}</a></span>
                @endif
            </p>
        </header>

        @if ($post->cover)
            <img src="{{ $post->cover->url() }}" alt="{{ $post->cover->alt }}"
                 width="{{ $post->cover->width }}" height="{{ $post->cover->height }}"
                 fetchpriority="high" decoding="async"
                 class="mt-8 h-auto w-full rounded-panel">
        @endif

        @unless ($preview)
            <x-site.ad-slot name="post_intro" />
        @endunless

        <div class="prose-site mt-8 border-t border-rule pt-8">
            {!! $firstPart !!}
        </div>

        @if ($tool)
            <x-site.tool-callout :tool="$tool" />
        @endif

        @unless ($preview)
            <x-site.ad-slot name="post_middle" />
        @endunless

        @if ($secondPart !== '')
            <div class="prose-site">
                {!! $secondPart !!}
            </div>
        @endif

        @if ($tool)
            <x-site.tool-callout :tool="$tool" />
        @endif

        @unless ($preview)
            <x-site.ad-slot name="post_end" />
        @endunless

        @include('site.partials.newsletter', ['source' => 'article'])
    </article>

    @if ($related->isNotEmpty())
        <section class="site-container pb-20 sm:pb-28" aria-labelledby="articles-proches">
            <x-site.section-title id="articles-proches">Dans la même catégorie</x-site.section-title>
            <ul class="mt-7 grid gap-x-10 gap-y-10 sm:grid-cols-3">
                @foreach ($related as $relatedPost)
                    <li data-related-post><x-site.post-card :post="$relatedPost" /></li>
                @endforeach
            </ul>
        </section>
    @endif
</x-layouts.site>
