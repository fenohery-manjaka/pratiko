<x-layouts.site :seo="$seo">
    <x-site.status-page label="Liste d'e-mails">
        <h1 class="title-lg mt-2">Inscription confirmée, merci !</h1>
        <p class="lead mt-4">Tu recevras un e-mail à chaque nouveau guide ou nouvel outil. Chaque e-mail contient un lien pour te désinscrire en un clic.</p>
        <p class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('tools.index') }}" class="btn-primary">Les outils</a>
            <a href="{{ route('blog.index') }}" class="btn-outline">Les guides</a>
        </p>
    </x-site.status-page>
</x-layouts.site>
