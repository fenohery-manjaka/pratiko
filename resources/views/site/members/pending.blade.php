<x-layouts.site :seo="$seo">
    <x-site.status-page label="Mon espace">
        <h1 class="title-lg mt-2">Vérifie ta boîte mail</h1>
        <p class="lead mt-4">Si l'adresse est valide, ton lien de connexion vient de partir. Il marche une seule fois, pendant {{ config('members.login_link_minutes') }} minutes.</p>
        <p class="mt-3 text-muted">Rien reçu d'ici quelques minutes ? Regarde dans les courriers indésirables, puis <a href="{{ route('members.login') }}" class="link-accent">demande un nouveau lien</a>.</p>
    </x-site.status-page>
</x-layouts.site>
