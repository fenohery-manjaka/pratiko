@props(['items'])

<nav aria-label="Fil d'Ariane" class="site-container pt-3 sm:pt-5">
    <ol class="flex flex-wrap items-center gap-x-2 text-[0.9375rem] text-muted">
        @foreach ($items as $item)
            <li class="flex items-center gap-2">
                @if (! $loop->last)
                    <a href="{{ $item['url'] }}" class="inline-flex min-h-11 items-center hover:text-ink hover:underline hover:underline-offset-4">{{ $item['name'] }}</a>
                    <span aria-hidden="true">/</span>
                @else
                    <span aria-current="page" class="text-ink">{{ $item['name'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
