<x-layouts.site :seo="$seo">
    <x-site.status-page label="Liste d'e-mails">
        @if ($done)
            <h1 class="title-lg mt-2">C'est fait, tu es désinscrit</h1>
            <p class="lead mt-4">Tu ne recevras plus aucun e-mail de notre part. Les outils et les guides restent en accès libre.</p>
        @else
            <h1 class="title-lg mt-2">Se désinscrire</h1>
            <p class="lead mt-4">Tu ne recevras plus les e-mails envoyés à <strong class="font-semibold break-all text-ink">{{ $subscriber->email }}</strong>.</p>
            <form method="POST" action="{{ route('newsletter.unsubscribe.store', $subscriber->token) }}" class="mt-8">
                @csrf
                <button type="submit" class="btn-primary">Me désinscrire</button>
            </form>
        @endif
    </x-site.status-page>
</x-layouts.site>
