<x-layouts.site :seo="$seo">
    <x-site.status-page label="Mon espace">
        <h1 class="title-lg mt-2">Ce lien ne marche plus</h1>
        <p class="lead mt-4">Il a déjà servi, il a plus de {{ config('members.login_link_minutes') }} minutes, ou tu as demandé un lien plus récent. Ta progression n'est pas perdue.</p>
        <p class="mt-8"><a href="{{ route('members.login') }}" class="btn-primary">Recevoir un nouveau lien</a></p>
    </x-site.status-page>
</x-layouts.site>
