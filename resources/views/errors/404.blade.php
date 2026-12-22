<x-layouts.site :seo="new \App\Support\Seo(title: 'Page introuvable', description: 'Cette page n\'existe pas ou a été déplacée.', noindex: true)">
    <x-site.status-page label="Erreur 404">
        <h1 class="title-lg mt-2">Cette page n'existe pas</h1>
        <p class="lead mt-4">Elle a peut-être été déplacée. Ces pages peuvent t'aider :</p>
        <ul class="mt-8 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
            <li><a href="{{ route('home') }}" class="btn-primary w-full sm:w-auto">Accueil</a></li>
            @if (Route::has('blog.index'))
                <li><a href="{{ route('blog.index') }}" class="btn-outline w-full sm:w-auto">Les guides</a></li>
            @endif
            @if (Route::has('tools.index'))
                <li><a href="{{ route('tools.index') }}" class="btn-outline w-full sm:w-auto">Les outils</a></li>
            @endif
        </ul>
    </x-site.status-page>
</x-layouts.site>
