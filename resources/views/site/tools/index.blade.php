<x-layouts.site :seo="$seo">
    <div class="site-container pt-6 pb-20 sm:pt-10 sm:pb-28">
        <h1 class="title-lg">Les outils gratuits</h1>
        <p class="lead mt-4 max-w-2xl">Chaque outil donne un résultat immédiat. Pas d'inscription, et ce que tu saisis reste dans ton navigateur.</p>

        @if ($tools->isEmpty())
            <p class="empty-note">Le premier outil arrive très bientôt.</p>
        @else
            <ul class="mt-8 border-t-2 border-ink sm:mt-12">
                @foreach ($tools as $tool)
                    <li><x-site.tool-card :tool="$tool" /></li>
                @endforeach
            </ul>
        @endif
    </div>
</x-layouts.site>
