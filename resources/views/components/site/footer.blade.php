@props(['siteName', 'publisher', 'ads' => false])

@inject('settings', 'App\Services\SiteSettings')

<footer class="mt-auto bg-forest text-white">
    <div class="site-container flex flex-col gap-6 py-9 md:flex-row md:items-center md:justify-between md:gap-10">
        <div>
            <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center text-[1.375rem] sm:text-2xl" aria-label="{{ $siteName }}, accueil">
                <x-site.logo :name="$siteName" dark />
            </a>
            @if ($tagline = $settings->get('site_tagline'))
                <p class="mt-1 max-w-md text-[0.9375rem] text-forest-muted">{{ $tagline }}</p>
            @endif
        </div>

        <nav aria-label="Liens utiles">
            <ul class="flex flex-wrap gap-x-6 gap-y-1">
                <li><a href="{{ route('contact.create') }}" class="inline-flex min-h-11 items-center text-white/85 underline-offset-8 hover:text-white hover:underline">Contact</a></li>
                <li><a href="{{ route('pages.legal') }}" class="inline-flex min-h-11 items-center text-white/85 underline-offset-8 hover:text-white hover:underline">Mentions légales</a></li>
                <li><a href="{{ route('pages.privacy') }}" class="inline-flex min-h-11 items-center text-white/85 underline-offset-8 hover:text-white hover:underline">Confidentialité</a></li>
                @if ($ads)
                    <li><a href="{{ route('pages.privacy') }}#cookies" data-manage-cookies class="inline-flex min-h-11 items-center text-white/85 underline-offset-8 hover:text-white hover:underline">Gérer mes cookies</a></li>
                @endif
            </ul>
        </nav>
    </div>
    <div class="border-t border-forest-line">
        <p class="site-container py-4 text-sm text-forest-muted">© {{ now()->year }} {{ $siteName }} · édité par {{ $publisher }}</p>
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
