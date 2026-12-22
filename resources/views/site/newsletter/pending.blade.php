<x-layouts.site :seo="$seo">
    <x-site.status-page label="Inscription, étape 2 sur 2">
        <h1 class="title-lg mt-2">Vérifie ta boîte mail</h1>
        <p class="lead mt-4">Si l'adresse est valide, un e-mail de confirmation vient de partir. Ouvre-le et clique sur le lien pour terminer l'inscription.</p>
        <p class="mt-3 text-muted">Rien reçu d'ici quelques minutes ? Regarde dans les courriers indésirables.</p>
        <p class="mt-8"><a href="{{ route('tools.index') }}" class="link-accent">Voir les outils gratuits</a></p>
    </x-site.status-page>
</x-layouts.site>
