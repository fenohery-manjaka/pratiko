{{--
    Inscription à la liste d'e-mails (double opt-in). $source : home, article ou tool.
    $wide : bande sur toute la largeur (accueil), sinon un encadré dans la page.
--}}
@php $isWide = $wide ?? false; @endphp

<section @class(['@container bg-surface', 'mt-16 border-t border-rule sm:mt-28' => $isWide, 'mt-14 rounded-panel border border-rule' => ! $isWide]) aria-labelledby="inscription-{{ $source }}">
    <div @class(['grid gap-6 @3xl:grid-cols-2 @3xl:items-center @3xl:gap-16', 'site-container py-11 sm:py-16' => $isWide, 'p-5 sm:p-8' => ! $isWide])>
        <div>
            <h2 id="inscription-{{ $source }}" class="title-sm">Reçois les nouveaux outils et guides</h2>
            <p class="mt-2.5 text-muted">Un e-mail par semaine au plus. Désinscription en un clic.</p>
        </div>

        <form method="POST" action="{{ route('newsletter.store') }}">
            @csrf
            <input type="hidden" name="source" value="{{ $source }}">
            <div class="hidden" aria-hidden="true">
                <label for="website-{{ $source }}">Ne pas remplir</label>
                <input id="website-{{ $source }}" type="text" name="website" tabindex="-1" autocomplete="off">
            </div>

            <label for="email-{{ $source }}" class="field-label">Ton adresse e-mail</label>
            <div class="flex flex-col gap-2.5 @md:flex-row">
                <input id="email-{{ $source }}" type="email" name="email" required autocomplete="email"
                       value="{{ old('email') }}"
                       @if ($errors->has('email')) aria-invalid="true" aria-describedby="inscription-erreur-{{ $source }}" @endif
                       class="field min-w-0 flex-1">
                <button type="submit" class="btn-primary min-h-12">M'inscrire</button>
            </div>

            <label class="mt-3.5 flex cursor-pointer items-start gap-2.5 text-[0.9375rem] leading-normal text-muted">
                <input type="checkbox" name="consent" value="1" required class="mt-0.5 size-5 shrink-0 accent-accent">
                <span>J'accepte de recevoir ces e-mails. Mon adresse sert seulement à cet envoi (<a href="{{ route('pages.privacy') }}" class="link-accent">confidentialité</a>).</span>
            </label>

            @if ($errors->has('email') || $errors->has('consent'))
                <p id="inscription-erreur-{{ $source }}" class="mt-3 text-sm font-semibold text-alert" role="alert">{{ $errors->first('email') ?: $errors->first('consent') }}</p>
            @endif
        </form>
    </div>
</section>
