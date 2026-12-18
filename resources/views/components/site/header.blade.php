@props(['siteName'])

<header class="border-b border-stone-200 bg-white">
    <div class="mx-auto flex max-w-5xl items-center justify-between gap-4 px-4 py-3">
        <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-bold tracking-tight text-stone-900">
            <span aria-hidden="true" class="grid size-8 place-items-center rounded-md bg-amber-700 text-sm font-black text-white">p</span>
            {{ $siteName }}
        </a>

        <nav aria-label="Navigation principale">
            <ul class="flex items-center gap-1 text-sm font-medium sm:gap-3">
                @foreach (\App\Support\SiteNavigation::main() as $item)
                    <li>
                        <a href="{{ $item['url'] }}"
                           @class([
                               'rounded-md px-2 py-2 hover:bg-stone-100 hover:text-amber-800',
                               'text-amber-800' => $item['active'],
                               'text-stone-700' => ! $item['active'],
                           ])
                           @if ($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>
</header>
