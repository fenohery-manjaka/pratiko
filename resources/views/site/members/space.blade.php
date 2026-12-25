<x-layouts.site :seo="$seo">
    @if ($suggestion)
        <x-slot:head>
            @vite('resources/js/tools/partage/suggestion-page.ts')
        </x-slot:head>
    @endif

    <div class="site-container max-w-4xl pt-6 pb-20 sm:pt-10 sm:pb-28">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="min-w-0">
                <h1 class="title-lg">Mon espace</h1>
                <p class="mt-2 break-all text-muted">{{ $member->email }}</p>
            </div>
            <form method="POST" action="{{ route('members.logout') }}">
                @csrf
                <button type="submit" class="btn-outline">Me déconnecter</button>
            </form>
        </div>

        <section class="mt-10" aria-labelledby="mes-outils">
            <h2 id="mes-outils" class="title-sm">Reprendre</h2>
            @if ($used->isEmpty())
                <p class="empty-note mt-4!">Tu n'as encore rien enregistré. Utilise un outil qui garde ta progression : il apparaîtra ici tout seul.</p>
            @else
                <ul class="mt-4 border-t-2 border-ink">
                    @foreach ($used as $row)
                        <li class="flex flex-wrap items-center justify-between gap-4 border-b border-rule py-5">
                            <div class="min-w-0">
                                <p class="text-xl font-semibold text-ink">{{ $row->tool->name }}</p>
                                <p class="mt-1 text-muted">{{ $row->summary ?: 'Utilisé '.$row->last_used_at->locale('fr')->diffForHumans() }}</p>
                            </div>
                            <a href="{{ route('tools.show', $row->tool) }}" @class(['btn-primary' => $loop->first, 'btn-outline' => ! $loop->first])>Reprendre<span class="sr-only"> : {{ $row->tool->name }}</span></a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        @if ($suggestion)
            <div class="mt-10">
                <x-site.suggestion :id="$suggestion->id" :phrase="$suggestion->phrase" :url="$suggestion->url()" :click-url="route('suggestions.click', $suggestion)" :hide-action="route('members.suggestions.hide', $suggestion)" />
            </div>
        @endif

        <p class="mt-10"><a href="{{ route('tools.index') }}" class="link-accent">Voir tous les outils</a></p>

        <section class="mt-14 border-t border-rule pt-8" aria-labelledby="mes-donnees">
            <h2 id="mes-donnees" class="title-sm">Mes données</h2>
            <p class="mt-3 max-w-2xl text-muted">On garde ton adresse e-mail, la date de ta dernière visite et ce que tes outils enregistrent. Un compte resté sans visite pendant deux ans est effacé.</p>
            <p class="mt-5"><a href="{{ route('members.export') }}" class="btn-outline">Télécharger mes données</a></p>

            <details class="mt-6" @if ($errors->has('confirmation')) open @endif>
                <summary class="inline-flex min-h-11 cursor-pointer items-center font-semibold text-alert">Supprimer mon compte</summary>
                <form method="POST" action="{{ route('members.destroy') }}" class="mt-3 max-w-2xl space-y-4 rounded-panel bg-alert-soft p-5">
                    @csrf
                    @method('DELETE')
                    <label class="flex cursor-pointer items-start gap-2.5 text-ink">
                        <input type="checkbox" name="confirmation" value="1" required class="mt-1 size-5 shrink-0 accent-alert">
                        <span>Je confirme : mon compte et toute ma progression seront effacés, sans retour possible.</span>
                    </label>
                    @if ($onMailingList)
                        <label class="flex cursor-pointer items-start gap-2.5 text-ink">
                            <input type="checkbox" name="newsletter" value="1" checked class="mt-1 size-5 shrink-0 accent-alert">
                            <span>Effacer aussi mon inscription à la liste d'e-mails.</span>
                        </label>
                    @endif
                    @error('confirmation') <p class="field-error">{{ $message }}</p> @enderror
                    <button type="submit" class="btn-outline border-alert! text-alert!">Supprimer définitivement</button>
                </form>
            </details>
        </section>
    </div>
</x-layouts.site>
