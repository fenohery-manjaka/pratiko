<x-layouts.site :seo="$seo">
    <x-site.status-page label="Contact">
        <h1 class="title-lg mt-2">Message envoyé, merci !</h1>
        <p class="lead mt-4">On te répond par e-mail sous quelques jours.</p>
        <a href="{{ route('home') }}" class="btn-primary mt-8">Retour à l'accueil</a>
    </x-site.status-page>
</x-layouts.site>
