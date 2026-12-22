<x-layouts.site :seo="$seo">
    <article class="site-reading pt-5 pb-20 sm:pt-10 sm:pb-28">
        <h1 class="title-lg">{{ $page->title }}</h1>
        <p class="mt-3 text-[0.9375rem] text-muted">Mis à jour le {{ $page->updated_at?->translatedFormat('j F Y') }}</p>

        <div class="prose-site mt-8 border-t border-rule pt-8">
            {!! $page->body_html !!}
        </div>
    </article>
</x-layouts.site>
