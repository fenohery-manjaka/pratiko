<x-layouts.site :seo="$seo">
    @php $hasGoals = $goals->isNotEmpty(); @endphp

    {{-- 1. La promesse. --}}
    <section @class(['bg-forest text-white', 'pb-28 sm:pb-40' => $hasGoals, 'pb-14 sm:pb-20' => ! $hasGoals])>
        <div class="site-container grid gap-4 pt-8 sm:pt-14 lg:grid-cols-[1.35fr_1fr] lg:items-end lg:gap-16 lg:pt-16">
            <h1 class="title-xl">Règle un problème concret en quelques minutes.</h1>
            <div class="lg:pb-2">
                <p class="text-[1.125rem] leading-relaxed text-forest-muted sm:text-[1.1875rem]">
                    Des outils gratuits pour le faire, des guides pour le comprendre, et bientôt des formations pour aller plus loin.
                </p>
                @unless ($hasGoals)
                    <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-2">
                        <a href="{{ route('blog.index') }}" class="btn-light">Lire les guides</a>
                        <a href="{{ route('tools.index') }}" class="inline-flex min-h-11 items-center font-semibold underline decoration-accent-light decoration-2 underline-offset-8 hover:text-accent-light">Voir les outils</a>
                    </div>
                @endunless
            </div>
        </div>
    </section>

    {{-- 2. « Je veux… » : du problème à l'outil et au guide. --}}
    @if ($hasGoals)
        @include('site.partials.home-goals', ['goals' => $goals])
    @endif

    {{-- 3. Les domaines. --}}
    @php $domainCount = $domains->count() + ($otherTools->isNotEmpty() ? 1 : 0); @endphp
    @if ($domainCount > 0)
        <section data-home-domains class="site-container pt-14 sm:pt-24" aria-labelledby="domaines-titre">
            <x-site.section-title id="domaines-titre" :href="$hasTools ? route('tools.index') : null" link-label="Tous les outils">Les domaines</x-site.section-title>
            <ul @class(['mt-6 grid gap-x-14 gap-y-10 sm:mt-9', 'md:grid-cols-2' => $domainCount > 1, 'lg:grid-cols-3' => $domainCount > 2])>
                @foreach ($domains as $domain)
                    <x-site.domain-card
                        :name="$domain->name"
                        :url="$domain->posts->isNotEmpty() ? $domain->url() : null"
                        :intro="$domain->seo_description ?: \App\Support\HtmlText::excerpt($domain->intro_html)"
                        :tools="$toolsByDomain->get($domain->slug, collect())->take(config('pratiko.home_domain_links'))"
                        :posts="$domain->posts"
                        :alone="$domainCount === 1" />
                @endforeach
                @if ($otherTools->isNotEmpty())
                    <x-site.domain-card name="Autres outils" :tools="$otherTools" :posts="[]" :alone="$domainCount === 1" />
                @endif
            </ul>
        </section>
    @endif

    {{-- 4. Les derniers guides. --}}
    @if ($latestPosts->isNotEmpty())
        <section class="site-container pt-14 sm:pt-24" aria-labelledby="articles-titre">
            <x-site.section-title id="articles-titre" :href="route('blog.index')" link-label="Tous les guides">Derniers guides</x-site.section-title>
            <div class="mt-6 grid gap-7 border-t-2 border-ink pt-6 sm:mt-9 sm:pt-7 lg:grid-cols-[1.15fr_1fr] lg:gap-16">
                <x-site.post-card :post="$latestPosts->first()" variant="feature" />
                @if ($latestPosts->count() > 1)
                    <ul class="border-t border-rule lg:-mt-5 lg:border-t-0">
                        @foreach ($latestPosts->skip(1) as $post)
                            <li><x-site.post-card :post="$post" variant="row" /></li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>
    @endif

    {{-- 5. L'inscription. --}}
    @include('site.partials.newsletter', ['source' => 'home', 'wide' => true])
</x-layouts.site>
