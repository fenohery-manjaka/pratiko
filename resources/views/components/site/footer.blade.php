@props(['siteName', 'publisher', 'ads' => false])

<footer class="mt-16 border-t border-stone-200 bg-white">
    <div class="mx-auto flex max-w-5xl flex-col gap-4 px-4 py-8 text-sm text-stone-600 sm:flex-row sm:items-center sm:justify-between">
        <p>© {{ now()->year }} {{ $siteName }} · édité par {{ $publisher }}</p>

        <nav aria-label="Liens utiles">
            <ul class="flex flex-wrap gap-x-4 gap-y-2">
                <li><a href="{{ route('contact.create') }}" class="hover:text-amber-800">Contact</a></li>
                <li><a href="{{ route('pages.legal') }}" class="hover:text-amber-800">Mentions légales</a></li>
                <li><a href="{{ route('pages.privacy') }}" class="hover:text-amber-800">Confidentialité</a></li>
                @if ($ads)
                    <li><a href="{{ route('pages.privacy') }}#cookies" data-manage-cookies class="hover:text-amber-800">Gérer mes cookies</a></li>
                @endif
            </ul>
        </nav>
    </div>
</footer>

@if ($ads)
    {{-- Rouvre le message de consentement de Google (CMP AdSense) ; sans lui, mène à la page Confidentialité. --}}
    <script>
        document.querySelector('[data-manage-cookies]')?.addEventListener('click', (event) => {
            if (window.googlefc?.showRevocationMessage) {
                event.preventDefault();
                window.googlefc.callbackQueue = window.googlefc.callbackQueue || [];
                window.googlefc.callbackQueue.push(window.googlefc.showRevocationMessage);
            }
        });
    </script>
@endif
