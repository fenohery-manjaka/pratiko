<x-layouts.site :seo="$seo">
    <div class="mx-auto max-w-5xl px-4 py-8">
        <h1 class="text-3xl font-extrabold tracking-tight text-stone-900 sm:text-4xl">{{ $category->name }}</h1>

        @if ($category->intro_html && $posts->onFirstPage())
            <div class="prose-site mt-4 max-w-3xl">{!! $category->intro_html !!}</div>
        @endif

        @if ($tool)
            <div class="max-w-3xl"><x-site.tool-callout :tool="$tool" /></div>
        @endif

        @if ($posts->isEmpty())
            <p class="mt-8 rounded-xl border border-dashed border-stone-300 bg-white p-6 text-stone-600">Aucun guide publié dans cette catégorie pour l'instant.</p>
        @else
            <ul class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <li><x-site.post-card :post="$post" /></li>
                @endforeach
            </ul>
            <x-site.pagination :paginator="$posts" />
        @endif
    </div>
</x-layouts.site>
