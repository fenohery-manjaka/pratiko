<x-layouts.site :seo="$seo">
    @if ($entry = $tool->viteEntry())
        <x-slot:head>
            @vite($entry)
            @if ($suggestions !== [] && ! $tool->showsOwnSuggestions())
                @vite('resources/js/tools/partage/suggestion-page.ts')
            @endif
        </x-slot:head>
    @endif

    <article class="site-container pt-5 pb-20 sm:pt-8 sm:pb-28">
        <header class="max-w-3xl">
            <h1 class="title-lg">{{ $tool->name }}</h1>
            @if ($tool->summary)
                <p class="lead mt-3">{{ $tool->summary }}</p>
            @endif
        </header>

        <div
            id="outil-{{ $tool->component_key }}"
            class="mt-7 min-h-[30rem]"
            data-usage-url="{{ route('tools.usage', $tool) }}"
            data-csrf-token="{{ csrf_token() }}"
            data-site-name="{{ $siteName }}"
            data-save-url="{{ route('members.data.show', $tool) }}"
            data-login-url="{{ route('members.login', ['outil' => $tool->slug]) }}"
            @if ($tool->showsOwnSuggestions()) data-suggestions="{{ json_encode($suggestions, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE) }}" @endif
        >
            <noscript>
                <p class="rounded-panel bg-warn-soft p-4 text-ink">Cet outil a besoin de JavaScript. Active-le dans ton navigateur pour l'utiliser ; le guide ci-dessous reste lisible.</p>
            </noscript>
        </div>

        @if (! $tool->showsOwnSuggestions())
            @foreach (array_values(array_filter($suggestions, fn (array $suggestion): bool => $suggestion['mecanisme'] === null)) as $suggestion)
                <div class="mt-7 empty:hidden">
                    <x-site.suggestion :id="$suggestion['id']" :phrase="$suggestion['phrase']" :url="$suggestion['url']" :click-url="$suggestion['clicUrl']" :hidden="! $loop->first" />
                </div>
            @endforeach
        @endif

        <x-site.ad-slot name="tool_below" />

        <div class="mt-14 max-w-3xl">
            @if ($tool->intro_html)
                <div class="prose-site">{!! $tool->intro_html !!}</div>
            @endif

            <x-site.ad-slot name="tool_text" />

            @if ($tool->howto_html)
                <section class="mt-14" aria-labelledby="mode-emploi">
                    <h2 id="mode-emploi" class="title-sm">Mode d'emploi</h2>
                    <div class="prose-site mt-4">{!! $tool->howto_html !!}</div>
                </section>
            @endif

            @if ($tool->faqs->isNotEmpty())
                <section class="mt-14" aria-labelledby="questions">
                    <h2 id="questions" class="title-sm">Questions fréquentes</h2>
                    <div class="mt-4 border-t border-rule">
                        @foreach ($tool->faqs as $faq)
                            <details class="group border-b border-rule" @if ($loop->first) open @endif>
                                <summary class="flex min-h-14 cursor-pointer list-none items-center justify-between gap-4 py-3 [&::-webkit-details-marker]:hidden">
                                    <h3 class="text-lg leading-snug font-semibold text-ink">{{ $faq->question }}</h3>
                                    <span aria-hidden="true" class="shrink-0 text-2xl leading-none font-normal text-accent transition-transform duration-200 group-open:rotate-45">+</span>
                                </summary>
                                <div class="prose-site pb-5 text-base!">{!! $faq->answer_html !!}</div>
                            </details>
                        @endforeach
                    </div>
                </section>
            @endif

            @if ($relatedPosts->isNotEmpty())
                <section class="mt-14" aria-labelledby="guides-lies">
                    <h2 id="guides-lies" class="title-sm">Guides pour aller plus loin</h2>
                    <ul class="mt-4 border-t border-rule">
                        @foreach ($relatedPosts as $related)
                            <li class="border-b border-rule">
                                <a href="{{ $related->url() }}" class="group flex min-h-14 items-center justify-between gap-4 py-3 font-semibold text-ink">
                                    <span class="group-hover:text-accent">{{ $related->title }}</span>
                                    <x-site.arrow />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @include('site.partials.newsletter', ['source' => 'tool'])
        </div>
    </article>
</x-layouts.site>
