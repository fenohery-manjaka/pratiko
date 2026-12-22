<x-layouts.site :seo="$seo">
    <div class="site-container pt-6 pb-20 sm:pt-10 sm:pb-28">
        <header class="flex flex-col gap-5 border-b border-rule pb-9 sm:flex-row sm:items-center sm:gap-7">
            @if ($author->avatar)
                <img src="{{ $author->avatar->url('card') }}" alt="{{ $author->avatar->alt }}"
                     width="112" height="112" class="size-24 shrink-0 rounded-full object-cover sm:size-28">
            @endif
            <div>
                <p class="eyebrow">Auteur</p>
                <h1 class="title-lg mt-1">{{ $author->name }}</h1>
                @if ($author->bio)
                    <p class="lead mt-3 max-w-2xl whitespace-pre-line">{{ $author->bio }}</p>
                @endif
                @if (! empty($author->links))
                    <ul class="mt-3 flex flex-wrap gap-x-5 gap-y-1 ">
                        @foreach ($author->links as $link)
                            <li><a href="{{ $link['url'] }}" rel="me noopener" class="link-accent inline-flex min-h-11 items-center">{{ $link['label'] }}</a></li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </header>

        <h2 class="title-sm mt-10">Ses guides</h2>
        @if ($posts->isEmpty())
            <p class="mt-4 text-muted">Aucun guide publié pour l'instant.</p>
        @else
            <ul class="mt-6 grid gap-x-10 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <li><x-site.post-card :post="$post" /></li>
                @endforeach
            </ul>
            <x-site.pagination :paginator="$posts" />
        @endif
    </div>
</x-layouts.site>
