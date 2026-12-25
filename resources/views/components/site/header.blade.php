@props(['siteName'])

<header class="bg-forest text-white">
    <div class="site-container flex min-h-16 items-center justify-between gap-2 sm:min-h-20">
        <a href="{{ route('home') }}" class="-ml-1 flex min-h-11 items-center rounded-tool px-1 text-[1.375rem] sm:text-2xl" aria-label="{{ $siteName }}, accueil">
            <x-site.logo :name="$siteName" dark />
        </a>

        <nav aria-label="Navigation principale">
            <ul class="-mr-1.5 flex items-center text-[0.9375rem] sm:-mr-3 sm:text-base">
                @foreach (\App\Support\SiteNavigation::main() as $item)
                    <li>
                        <a href="{{ $item['url'] }}"
                           @class([
                               'flex min-h-11 items-center px-1.5 whitespace-nowrap underline-offset-8 hover:text-white hover:underline sm:px-3.5',
                               'font-semibold text-white underline decoration-accent-light decoration-2' => $item['active'],
                               'text-white/85' => ! $item['active'],
                           ])
                           @if ($item['active']) aria-current="page" @endif>
                            @if ($item['iconOnMobile'])
                                {{-- Sur téléphone, l'icône seule : le menu tient sur 360 px. --}}
                                <svg class="size-6 sm:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="8" r="4" /><path d="M4.5 20c1-3.8 4-5.5 7.5-5.5s6.5 1.7 7.5 5.5" /></svg>
                                <span class="sr-only sm:not-sr-only">{{ $item['label'] }}</span>
                            @else
                                {{ $item['label'] }}
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>
</header>
