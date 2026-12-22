<x-layouts.site :seo="$seo">
    <div class="site-container pt-6 pb-20 sm:pt-10 sm:pb-28">
        <h1 class="title-lg">Les guides</h1>
        <p class="lead mt-4 max-w-2xl">Des réponses claires, des exemples chiffrés et le bon outil pour passer à l'action.</p>

        @include('site.blog.partials.categories', ['current' => null])

        @if ($posts->isEmpty())
            <p class="empty-note">Les premiers guides arrivent bientôt.</p>
        @else
            @include('site.blog.partials.list', ['posts' => $posts])
        @endif
    </div>
</x-layouts.site>
