<x-layouts.site :seo="$seo">
    <div class="mx-auto max-w-2xl px-4 py-12 text-center">
        <h1 class="text-3xl font-extrabold tracking-tight text-stone-900">Message envoyé, merci !</h1>
        <p class="mt-3 text-stone-700">On te répond par e-mail sous quelques jours.</p>
        <a href="{{ route('home') }}" class="mt-6 inline-flex rounded-lg bg-amber-700 px-5 py-3 font-semibold text-white hover:bg-amber-800">Retour à l'accueil</a>
    </div>
</x-layouts.site>
