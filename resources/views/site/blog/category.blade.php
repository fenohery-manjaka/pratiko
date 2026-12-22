<x-layouts.site :seo="$seo">
    <div class="site-container pt-6 pb-20 sm:pt-10 sm:pb-28">
        <h1 class="title-lg">{{ $category->name }}</h1>

        @if ($category->intro_html && $posts->onFirstPage())
            <div class="prose-site mt-4 max-w-2xl text-muted">{!! $category->intro_html !!}</div>
        @endif

        @if ($tool)
            <x-site.tool-callout :tool="$tool" />
        @endif

        @if ($posts->isEmpty())
            <p class="empty-note">Aucun guide publié dans cette catégorie pour l'instant.</p>
        @else
            @include('site.blog.partials.list', ['posts' => $posts])
        @endif
    </div>
</x-layouts.site>
