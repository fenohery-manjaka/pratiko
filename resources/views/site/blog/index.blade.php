<x-layouts.site :seo="$seo">
    <div class="mx-auto max-w-5xl px-4 py-8">
        <h1 class="text-3xl font-extrabold tracking-tight text-stone-900 sm:text-4xl">Guides et conseils</h1>
        <p class="mt-3 max-w-2xl text-stone-700">Des réponses claires aux questions de chantier, avec des exemples calculés et les liens vers les bons outils.</p>

        @if ($categories->isNotEmpty())
            <nav aria-label="Catégories" class="mt-6">
                <ul class="flex flex-wrap gap-2 text-sm">
                    @foreach ($categories as $category)
                        <li><a href="{{ $category->url() }}" class="inline-flex rounded-full border border-stone-300 bg-white px-3 py-1.5 font-medium text-stone-700 hover:border-amber-700 hover:text-amber-800">{{ $category->name }}</a></li>
                    @endforeach
                </ul>
            </nav>
        @endif

        @if ($posts->isEmpty())
            <p class="mt-8 rounded-xl border border-dashed border-stone-300 bg-white p-6 text-stone-600">Les premiers guides arrivent bientôt.</p>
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
