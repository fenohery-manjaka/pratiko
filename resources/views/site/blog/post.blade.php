<x-layouts.site :seo="$seo">
    @if ($preview)
        <div class="bg-amber-700 px-4 py-2 text-center text-sm font-semibold text-white">
            Aperçu {{ $post->isPublished() ? 'de l\'article publié' : 'du brouillon' }} : cette page n'est pas indexée.
        </div>
    @endif

    <article class="mx-auto max-w-3xl px-4 py-6">
        <header>
            <p class="text-sm font-semibold uppercase tracking-wide text-amber-800">
                <a href="{{ $post->category->url() }}" class="hover:underline">{{ $post->category->name }}</a>
            </p>
            <h1 class="mt-2 text-3xl font-extrabold leading-tight tracking-tight text-stone-900 sm:text-4xl">{{ $post->title }}</h1>
            @if ($post->excerpt)
                <p class="mt-3 text-lg text-stone-700">{{ $post->excerpt }}</p>
            @endif
            <p class="mt-4 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-stone-600">
                <span>Par
                    @if ($post->author->slug)
                        <a href="{{ route('authors.show', $post->author) }}" class="font-semibold text-stone-800 hover:text-amber-800">{{ $post->author->name }}</a>
                    @else
                        <span class="font-semibold text-stone-800">{{ $post->author->name }}</span>
                    @endif
                </span>
                @if ($date = $post->contentDate())
                    <span aria-hidden="true">·</span>
                    <span>Mis à jour le <time datetime="{{ $date->toDateString() }}">{{ $date->translatedFormat('j F Y') }}</time></span>
                @endif
                <span aria-hidden="true">·</span>
                <span>{{ $post->reading_time }} min de lecture</span>
            </p>
        </header>

        @if ($post->cover)
            <img src="{{ $post->cover->url() }}" alt="{{ $post->cover->alt }}"
                 width="{{ $post->cover->width }}" height="{{ $post->cover->height }}"
                 fetchpriority="high" decoding="async"
                 class="mt-6 h-auto w-full rounded-xl">
        @endif

        @unless ($preview)
            <x-site.ad-slot name="post_intro" />
        @endunless

        <div class="prose-site mt-8">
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

        @if ($related->isNotEmpty())
            <section class="mt-12" aria-labelledby="articles-proches">
                <h2 id="articles-proches" class="text-2xl font-bold tracking-tight text-stone-900">Dans la même catégorie</h2>
                <ul class="mt-4 grid gap-4 sm:grid-cols-3">
                    @foreach ($related as $relatedPost)
                        <li data-related-post><x-site.post-card :post="$relatedPost" /></li>
                    @endforeach
                </ul>
            </section>
        @endif
    </article>
</x-layouts.site>
