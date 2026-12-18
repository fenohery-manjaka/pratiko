<x-layouts.site :seo="$seo">
    <section class="mx-auto max-w-2xl px-4 py-12">
        @if ($done)
            <h1 class="text-3xl font-extrabold tracking-tight text-stone-900">C'est fait, tu es désinscrit</h1>
            <p class="mt-4 text-lg text-stone-700">Tu ne recevras plus aucun e-mail de notre part. Les calculateurs et les guides restent en accès libre.</p>
        @else
            <h1 class="text-3xl font-extrabold tracking-tight text-stone-900">Se désinscrire</h1>
            <p class="mt-4 text-lg text-stone-700">Tu ne recevras plus les e-mails envoyés à {{ $subscriber->email }}.</p>
            <form method="POST" action="{{ route('newsletter.unsubscribe.store', $subscriber->token) }}" class="mt-6">
                @csrf
                <button type="submit" class="min-h-11 rounded-lg bg-stone-900 px-5 font-semibold text-white hover:bg-stone-700">Me désinscrire</button>
            </form>
        @endif
    </section>
</x-layouts.site>
