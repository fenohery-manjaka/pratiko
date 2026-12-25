<x-layouts.site :seo="$seo">
    <x-site.status-page label="Mon espace">
        <h1 class="title-lg mt-2">Plus qu'un clic</h1>
        <p class="lead mt-4">Tu vas te connecter avec <strong class="font-semibold break-all text-ink">{{ $member->email }}</strong>.</p>
        <form method="POST" action="{{ $action }}" class="mt-8">
            @csrf
            <button type="submit" class="btn-primary min-h-12">Me connecter</button>
        </form>
    </x-site.status-page>
</x-layouts.site>
