<x-layouts.site :seo="$seo">
    <div class="site-container pt-6 pb-20 sm:pt-10 sm:pb-28">
        <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.3fr)] lg:gap-14">
            <div>
                <h1 class="title-lg">Contact</h1>
                <p class="lead mt-4 max-w-md">
                    Une question, une erreur repérée ou une idée d'outil&nbsp;? Écris-nous&nbsp;: on lit tout et on répond sous quelques jours.
                </p>
            </div>

            <form method="POST" action="{{ route('contact.store') }}" class="space-y-5 rounded-panel border border-rule bg-surface p-5 sm:p-8" novalidate>
                @csrf

                <div>
                    <label for="name" class="field-label">Ton nom</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="100" autocomplete="name"
                           class="field"
                           @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                    @error('name') <p id="name-error" class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="field-label">Ton adresse e-mail</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email" inputmode="email"
                           class="field"
                           @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email') <p id="email-error" class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="message" class="field-label">Ton message</label>
                    <textarea id="message" name="message" rows="6" required maxlength="5000"
                              class="field py-2.5"
                              @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message') }}</textarea>
                    @error('message') <p id="message-error" class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="hidden" aria-hidden="true">
                    <label for="website">Ne pas remplir ce champ</label>
                    <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                </div>

                <p class="text-[0.9375rem] leading-relaxed text-muted">
                    Ton nom, ton e-mail et ton message servent seulement à te répondre. Ils sont effacés au bout de 12 mois.
                    Détails dans la page <a href="{{ route('pages.privacy') }}" class="link-accent">Confidentialité</a>.
                </p>

                <button type="submit" class="btn-primary min-h-12 w-full sm:w-auto">
                    Envoyer le message
                </button>
            </form>
        </div>
    </div>
</x-layouts.site>
