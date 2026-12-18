@props(['items'])

<nav aria-label="Fil d'Ariane" class="mx-auto max-w-5xl px-4 pt-4 text-sm text-stone-600">
    <ol class="flex flex-wrap items-center gap-1">
        @foreach ($items as $item)
            <li class="flex items-center gap-1">
                @if (! $loop->last)
                    <a href="{{ $item['url'] }}" class="hover:text-amber-800 hover:underline">{{ $item['name'] }}</a>
                    <span aria-hidden="true" class="text-stone-400">/</span>
                @else
                    <span aria-current="page" class="text-stone-900">{{ $item['name'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
