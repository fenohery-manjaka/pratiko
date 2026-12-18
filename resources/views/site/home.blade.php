<x-layouts.site :seo="$seo">
    <section class="border-b border-stone-200 bg-white">
        <div class="mx-auto max-w-5xl px-4 py-12 sm:py-16">
            <p class="text-sm font-semibold uppercase tracking-wide text-amber-800">{{ app(\App\Services\SiteSettings::class)->get('site_tagline') }}</p>
            <h1 class="mt-3 max-w-2xl text-3xl font-extrabold tracking-tight text-stone-900 sm:text-5xl">
                Calcule juste avant de couper, de couler ou d'acheter.
            </h1>
            <p class="mt-4 max-w-2xl text-lg text-stone-700">
                Des calculateurs gratuits, sans inscription, qui donnent un résultat en moins d'une minute sur ton téléphone,
                et des guides clairs pour comprendre chaque chiffre.
            </p>
            @if (Route::has('tools.index'))
                <a href="{{ route('tools.index') }}" class="mt-6 inline-flex items-center rounded-lg bg-amber-700 px-5 py-3 font-semibold text-white hover:bg-amber-800">
                    Voir les calculateurs
                </a>
            @endif
        </div>
    </section>

    @isset($tools)
        @if ($tools->isNotEmpty())
            <section class="mx-auto max-w-5xl px-4 pt-12" aria-labelledby="outils-titre">
                <h2 id="outils-titre" class="text-2xl font-bold text-stone-900">Les calculateurs</h2>
                <ul class="mt-6 grid gap-4 sm:grid-cols-2">
                    @foreach ($tools as $tool)
                        <li>
                            <x-site.tool-card :tool="$tool" />
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    @endisset

    @isset($latestPosts)
        @if ($latestPosts->isNotEmpty())
            <section class="mx-auto max-w-5xl px-4 pt-12" aria-labelledby="articles-titre">
                <h2 id="articles-titre" class="text-2xl font-bold text-stone-900">Derniers guides</h2>
                <ul class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($latestPosts as $post)
                        <li>
                            <x-site.post-card :post="$post" />
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    @endisset

    <div class="mx-auto max-w-5xl px-4">
        @include('site.partials.newsletter', ['source' => 'home'])
    </div>
</x-layouts.site>
