<x-layouts.site :seo="new \App\Support\Seo(title: 'Page introuvable', description: 'Cette page n\'existe pas ou a été déplacée.', noindex: true)">
    <div class="mx-auto max-w-2xl px-4 py-16 text-center">
        <p class="text-sm font-semibold text-amber-800">Erreur 404</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-stone-900">Cette page n'existe pas</h1>
        <p class="mt-3 text-stone-700">Elle a peut-être été déplacée. Ces pages peuvent t'aider :</p>
        <ul class="mt-6 flex flex-col items-center gap-3 sm:flex-row sm:justify-center">
            <li><a href="{{ route('home') }}" class="inline-flex rounded-lg bg-amber-700 px-5 py-3 font-semibold text-white hover:bg-amber-800">Accueil</a></li>
            @if (Route::has('tools.index'))
                <li><a href="{{ route('tools.index') }}" class="inline-flex rounded-lg border border-stone-300 bg-white px-5 py-3 font-semibold text-stone-800 hover:border-amber-700">Les calculateurs</a></li>
            @endif
            @if (Route::has('blog.index'))
                <li><a href="{{ route('blog.index') }}" class="inline-flex rounded-lg border border-stone-300 bg-white px-5 py-3 font-semibold text-stone-800 hover:border-amber-700">Les guides</a></li>
            @endif
        </ul>
    </div>
</x-layouts.site>
