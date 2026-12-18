<x-layouts.site :seo="$seo">
    <section class="mx-auto max-w-2xl px-4 py-12">
        <h1 class="text-3xl font-extrabold tracking-tight text-stone-900">Vérifie ta boîte mail</h1>
        <p class="mt-4 text-lg text-stone-700">Si l'adresse est valide, un e-mail de confirmation vient de partir. Ouvre-le et clique sur le lien pour terminer l'inscription.</p>
        <p class="mt-3 text-stone-600">Rien reçu d'ici quelques minutes ? Regarde dans les courriers indésirables.</p>
        <p class="mt-8"><a href="{{ route('tools.index') }}" class="font-semibold text-amber-800 underline underline-offset-2">Voir les calculateurs gratuits</a></p>
    </section>
</x-layouts.site>
