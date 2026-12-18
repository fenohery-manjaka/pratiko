<x-layouts.site :seo="$seo">
    <article class="mx-auto max-w-3xl px-4 py-8">
        <h1 class="text-3xl font-extrabold tracking-tight text-stone-900 sm:text-4xl">{{ $page->title }}</h1>
        <p class="mt-2 text-sm text-stone-500">Mis à jour le {{ $page->updated_at?->translatedFormat('j F Y') }}</p>

        <div class="prose-site mt-8">
            {!! $page->body_html !!}
        </div>
    </article>
</x-layouts.site>
