{{--
    « Je veux… » : à gauche les besoins, à droite l'outil, le guide et la formation du besoin choisi.
    Tous les panneaux sont dans le HTML ; sans JavaScript ils s'affichent les uns sous les autres.
--}}
<section data-home-goals class="site-container relative -mt-20 sm:-mt-24" aria-labelledby="je-veux-titre">
    <div class="grid overflow-hidden rounded-panel border border-rule bg-white shadow-panel lg:grid-cols-[24.5rem_minmax(0,1fr)]">
        <div class="border-b border-rule bg-surface pt-5 pb-2 lg:border-r lg:border-b-0 lg:pt-6 lg:pb-4">
            <h2 id="je-veux-titre" class="px-[1.125rem] pb-3 text-[0.9375rem] text-muted sm:px-7">Je veux…</h2>
            <ul>
                @foreach ($goals as $tool)
                    <li>
                        <button type="button" data-home-goal aria-pressed="{{ $loop->first ? 'true' : 'false' }}" aria-controls="besoin-{{ $tool->id }}"
                                class="group flex min-h-12 w-full cursor-pointer items-center justify-between gap-4 border-l-[3px] border-transparent px-[0.9375rem] text-left text-[1.0625rem] font-medium hover:bg-rule/50 focus-visible:-outline-offset-2 aria-pressed:border-accent aria-pressed:bg-white aria-pressed:font-semibold sm:px-[1.5625rem] lg:min-h-[3.625rem] lg:text-lg">
                            {{ $tool->goal() }}
                            <x-site.arrow class="opacity-0 group-aria-pressed:opacity-100" />
                        </button>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="px-[1.125rem] pt-2 pb-1 sm:px-10 sm:pt-4">
            @foreach ($goals as $tool)
                <ul id="besoin-{{ $tool->id }}" data-home-goal-panel class="divide-y divide-rule">
                    <x-site.goal-step label="L'outil" :title="$tool->name" :text="$tool->summary">
                        <a href="{{ route('tools.show', $tool) }}" class="btn-primary" aria-label="Ouvrir l'outil : {{ $tool->name }}">Ouvrir</a>
                    </x-site.goal-step>
                    @if ($guide = $tool->latestGuide)
                        <x-site.goal-step label="Le guide" :title="$guide->title" :text="$guide->excerpt">
                            <a href="{{ $guide->url() }}" class="btn-outline" aria-label="Lire le guide : {{ $guide->title }}">Lire</a>
                        </x-site.goal-step>
                    @endif
                    <x-site.goal-step label="La formation" title="Pour aller plus loin">
                        <span class="text-[0.9375rem] text-muted">Bientôt</span>
                    </x-site.goal-step>
                </ul>
            @endforeach
        </div>
    </div>

    <script>
        (() => {
            const buttons = document.querySelectorAll('[data-home-goal]');
            const panels = document.querySelectorAll('[data-home-goal-panel]');
            const select = (button) => {
                buttons.forEach((other) => other.setAttribute('aria-pressed', String(other === button)));
                panels.forEach((panel) => { panel.hidden = panel.id !== button.getAttribute('aria-controls'); });
            };
            buttons.forEach((button) => button.addEventListener('click', () => select(button)));
            select(buttons[0]);
        })();
    </script>
</section>
