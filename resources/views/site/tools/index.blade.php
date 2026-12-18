<x-layouts.site :seo="$seo">
    <div class="mx-auto max-w-5xl px-4 py-8">
        <h1 class="text-3xl font-extrabold tracking-tight text-stone-900 sm:text-4xl">Calculateurs gratuits</h1>
        <p class="mt-3 max-w-2xl text-stone-700">
            Chaque calculateur donne un résultat immédiat, avec un dessin et les repères de confort.
            Pas d'inscription, et tes mesures restent dans ton navigateur.
        </p>

        @if ($tools->isEmpty())
            <p class="mt-8 rounded-xl border border-dashed border-stone-300 bg-white p-6 text-stone-600">Le premier calculateur arrive très bientôt.</p>
        @else
            <ul class="mt-8 grid gap-4 sm:grid-cols-2">
                @foreach ($tools as $tool)
                    <li><x-site.tool-card :tool="$tool" /></li>
                @endforeach
            </ul>
        @endif
    </div>
</x-layouts.site>
