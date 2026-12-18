{{-- Inscription à la liste d'e-mails (double opt-in). $source : home, article ou tool. --}}
<section class="mt-12 rounded-2xl border border-amber-200 bg-amber-50 p-5 sm:p-6" aria-labelledby="inscription-{{ $source }}">
    <h2 id="inscription-{{ $source }}" class="text-xl font-bold tracking-tight text-stone-900">Reçois les prochains guides et calculateurs</h2>
    <p class="mt-2 text-stone-700">Un e-mail quand un nouveau guide ou un nouvel outil sort. Pas plus d'un par semaine, désinscription en un clic.</p>

    <form method="POST" action="{{ route('newsletter.store') }}" class="mt-4 grid gap-3">
        @csrf
        <input type="hidden" name="source" value="{{ $source }}">
        <div class="hidden" aria-hidden="true">
            <label for="website-{{ $source }}">Ne pas remplir</label>
            <input id="website-{{ $source }}" type="text" name="website" tabindex="-1" autocomplete="off">
        </div>

        <div class="flex flex-col gap-2 sm:flex-row">
            <label for="email-{{ $source }}" class="sr-only">Ton adresse e-mail</label>
            <input id="email-{{ $source }}" type="email" name="email" required autocomplete="email" placeholder="ton.adresse@exemple.fr"
                   value="{{ old('email') }}"
                   class="min-h-11 flex-1 rounded-lg border border-stone-300 bg-white px-3 text-base focus:border-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-600/30">
            <button type="submit" class="min-h-11 rounded-lg bg-amber-700 px-5 font-semibold text-white hover:bg-amber-800">M'inscrire</button>
        </div>

        <label class="flex items-start gap-2 text-sm text-stone-700">
            <input type="checkbox" name="consent" value="1" required class="mt-0.5 size-4 accent-amber-700">
            <span>J'accepte de recevoir ces e-mails. Mon adresse sert seulement à cet envoi (<a href="{{ route('pages.privacy') }}" class="underline">confidentialité</a>).</span>
        </label>

        @if ($errors->has('email') || $errors->has('consent'))
            <p class="text-sm text-red-700" role="alert">{{ $errors->first('email') ?: $errors->first('consent') }}</p>
        @endif
    </form>
</section>
