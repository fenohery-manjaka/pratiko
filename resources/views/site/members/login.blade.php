<x-layouts.site :seo="$seo">
    <x-site.status-page label="Mon espace">
        <h1 class="title-lg mt-2">Garde ta progression</h1>
        <p class="lead mt-4">Un seul compte pour tous les outils. Pas de mot de passe : tu reçois un lien par e-mail, tu cliques, tu es connecté.</p>
        <p class="mt-3 text-muted">Les outils marchent aussi sans compte. Il sert seulement à retrouver ton travail sur tous tes appareils.</p>

        @if (session('status'))
            <p class="mt-6 rounded-panel bg-accent-soft p-4 font-semibold text-ink" role="status">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('members.login.store') }}" class="mt-8 space-y-4 rounded-panel border border-rule bg-surface p-5 sm:p-8">
            @csrf
            @if ($tool)
                <input type="hidden" name="outil" value="{{ $tool->slug }}">
            @endif
            <div class="hidden" aria-hidden="true">
                <label for="website">Ne pas remplir ce champ</label>
                <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
            </div>

            <div>
                <label for="email" class="field-label">Ton adresse e-mail</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email" inputmode="email" class="field"
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email') <p id="email-error" class="field-error">{{ $message }}</p> @enderror
            </div>

            <label class="flex cursor-pointer items-start gap-2.5 text-[0.9375rem] leading-normal text-muted">
                <input type="checkbox" name="newsletter" value="1" class="mt-0.5 size-5 shrink-0 accent-accent">
                <span>Je veux aussi recevoir les nouveaux outils et guides par e-mail (facultatif).</span>
            </label>

            <button type="submit" class="btn-primary min-h-12 w-full sm:w-auto">Recevoir mon lien</button>

            <p class="text-[0.9375rem] leading-relaxed text-muted">
                Ton adresse sert à te connecter, et aux nouveautés seulement si tu coches la case. Tu peux supprimer ton compte à tout moment.
                Détails dans la page <a href="{{ route('pages.privacy') }}" class="link-accent">Confidentialité</a>.
            </p>
        </form>
    </x-site.status-page>
</x-layouts.site>
