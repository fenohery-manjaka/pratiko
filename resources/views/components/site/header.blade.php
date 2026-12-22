@props(['siteName'])

<header class="bg-forest text-white">
    <div class="site-container flex min-h-16 items-center justify-between gap-3 sm:min-h-20">
        <a href="{{ route('home') }}" class="-ml-1 flex min-h-11 items-center rounded-tool px-1 text-[1.375rem] sm:text-2xl" aria-label="{{ $siteName }}, accueil">
            <x-site.logo :name="$siteName" dark />
        </a>

        <nav aria-label="Navigation principale">
            <ul class="-mr-2 flex items-center text-[0.9375rem] sm:-mr-3 sm:text-base">
                @foreach (\App\Support\SiteNavigation::main() as $item)
                    <li>
                        <a href="{{ $item['url'] }}"
                           @class([
                               'flex min-h-11 items-center px-2 underline-offset-8 hover:text-white hover:underline sm:px-3.5',
                               'font-semibold text-white underline decoration-accent-light decoration-2' => $item['active'],
                               'text-white/85' => ! $item['active'],
                           ])
                           @if ($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>
</header>
