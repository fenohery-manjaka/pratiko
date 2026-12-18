<x-layouts.site :seo="$seo">
    <div class="mx-auto max-w-2xl px-4 py-8">
        <h1 class="text-3xl font-extrabold tracking-tight text-stone-900 sm:text-4xl">Contact</h1>
        <p class="mt-3 text-stone-700">
            Une question sur un calcul, une erreur repérée ou une idée d'outil ? Écris-nous : on lit tout et on répond sous quelques jours.
        </p>

        <form method="POST" action="{{ route('contact.store') }}" class="mt-8 space-y-5 rounded-xl border border-stone-200 bg-white p-5 sm:p-6" novalidate>
            @csrf

            <div>
                <label for="name" class="block text-sm font-semibold text-stone-800">Ton nom</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="100" autocomplete="name"
                       class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2.5 text-base focus:border-amber-700 focus:outline-none focus:ring-2 focus:ring-amber-700/30"
                       @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                @error('name') <p id="name-error" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-stone-800">Ton adresse e-mail</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email" inputmode="email"
                       class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2.5 text-base focus:border-amber-700 focus:outline-none focus:ring-2 focus:ring-amber-700/30"
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email') <p id="email-error" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="message" class="block text-sm font-semibold text-stone-800">Ton message</label>
                <textarea id="message" name="message" rows="6" required maxlength="5000"
                          class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2.5 text-base focus:border-amber-700 focus:outline-none focus:ring-2 focus:ring-amber-700/30"
                          @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message') }}</textarea>
                @error('message') <p id="message-error" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="hidden" aria-hidden="true">
                <label for="website">Ne pas remplir ce champ</label>
                <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
            </div>

            <p class="text-xs text-stone-500">
                Ton nom, ton e-mail et ton message servent seulement à te répondre. Ils sont effacés au bout de 12 mois.
                Détails dans la page <a href="{{ route('pages.privacy') }}" class="underline hover:text-amber-800">Confidentialité</a>.
            </p>

            <button type="submit" class="w-full rounded-lg bg-amber-700 px-5 py-3 font-semibold text-white hover:bg-amber-800 sm:w-auto">
                Envoyer le message
            </button>
        </form>
    </div>
</x-layouts.site>
