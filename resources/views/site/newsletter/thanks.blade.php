<x-layouts.site :seo="$seo">
    <section class="mx-auto max-w-2xl px-4 py-12">
        <h1 class="text-3xl font-extrabold tracking-tight text-stone-900">Inscription confirmée, merci !</h1>
        <p class="mt-4 text-lg text-stone-700">Tu recevras un e-mail à chaque nouveau guide ou nouveau calculateur. Chaque e-mail contient un lien pour te désinscrire en un clic.</p>
        <p class="mt-8 flex flex-wrap gap-4">
            <a href="{{ route('tools.index') }}" class="rounded-lg bg-amber-700 px-5 py-3 font-semibold text-white hover:bg-amber-800">Les calculateurs</a>
            <a href="{{ route('blog.index') }}" class="rounded-lg border border-stone-300 px-5 py-3 font-semibold text-stone-800 hover:bg-white">Les guides</a>
        </p>
    </section>
</x-layouts.site>
