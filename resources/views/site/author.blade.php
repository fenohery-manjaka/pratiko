<x-layouts.site :seo="$seo">
    <div class="mx-auto max-w-5xl px-4 py-8">
        <header class="flex flex-col gap-5 sm:flex-row sm:items-center">
            @if ($author->avatar)
                <img src="{{ $author->avatar->url('card') }}" alt="{{ $author->avatar->alt }}"
                     width="96" height="96" class="size-24 shrink-0 rounded-full object-cover">
            @endif
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight text-stone-900">{{ $author->name }}</h1>
                @if ($author->bio)
                    <p class="mt-2 max-w-2xl whitespace-pre-line text-stone-700">{{ $author->bio }}</p>
                @endif
                @if (! empty($author->links))
                    <ul class="mt-3 flex flex-wrap gap-3 text-sm">
                        @foreach ($author->links as $link)
                            <li><a href="{{ $link['url'] }}" rel="me noopener" class="font-semibold text-amber-800 hover:underline">{{ $link['label'] }}</a></li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </header>

        <h2 class="mt-10 text-2xl font-bold tracking-tight text-stone-900">Ses guides</h2>
        @if ($posts->isEmpty())
            <p class="mt-4 text-stone-600">Aucun guide publié pour l'instant.</p>
        @else
            <ul class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <li><x-site.post-card :post="$post" /></li>
                @endforeach
            </ul>
            <x-site.pagination :paginator="$posts" />
        @endif
    </div>
</x-layouts.site>
