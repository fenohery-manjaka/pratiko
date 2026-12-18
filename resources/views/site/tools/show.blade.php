<x-layouts.site :seo="$seo">
    @if ($entry = $tool->viteEntry())
        <x-slot:head>
            @vite($entry)
        </x-slot:head>
    @endif

    <article class="mx-auto max-w-5xl px-4 py-6">
        <header class="max-w-3xl">
            <h1 class="text-3xl font-extrabold tracking-tight text-stone-900 sm:text-4xl">{{ $tool->name }}</h1>
            @if ($tool->summary)
                <p class="mt-3 text-lg text-stone-700">{{ $tool->summary }}</p>
            @endif
        </header>

        <div
            id="outil-{{ $tool->component_key }}"
            class="mt-6 min-h-[30rem]"
            data-usage-url="{{ route('tools.usage', $tool) }}"
            data-csrf-token="{{ csrf_token() }}"
            data-site-name="{{ $siteName }}"
        >
            <noscript>
                <p class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-amber-900">Le calculateur a besoin de JavaScript. Active-le dans ton navigateur pour l'utiliser ; le guide ci-dessous reste lisible.</p>
            </noscript>
        </div>

        <x-site.ad-slot name="tool_below" />

        <div class="mt-12 max-w-3xl">
            @if ($tool->intro_html)
                <div class="prose-site">{!! $tool->intro_html !!}</div>
            @endif

            <x-site.ad-slot name="tool_text" />

            @if ($tool->howto_html)
                <section class="mt-10" aria-labelledby="mode-emploi">
                    <h2 id="mode-emploi" class="text-2xl font-bold tracking-tight text-stone-900">Mode d'emploi</h2>
                    <div class="prose-site mt-4">{!! $tool->howto_html !!}</div>
                </section>
            @endif

            @if ($tool->faqs->isNotEmpty())
                <section class="mt-10" aria-labelledby="questions">
                    <h2 id="questions" class="text-2xl font-bold tracking-tight text-stone-900">Questions fréquentes</h2>
                    <div class="mt-4 divide-y divide-stone-200 rounded-xl border border-stone-200 bg-white">
                        @foreach ($tool->faqs as $faq)
                            <details class="group p-4" @if ($loop->first) open @endif>
                                <summary class="flex cursor-pointer list-none items-start justify-between gap-4 font-semibold text-stone-900">
                                    <h3 class="text-base">{{ $faq->question }}</h3>
                                    <span aria-hidden="true" class="text-amber-800 group-open:rotate-45 transition">+</span>
                                </summary>
                                <div class="prose-site mt-3 !text-base">{!! $faq->answer_html !!}</div>
                            </details>
                        @endforeach
                    </div>
                </section>
            @endif

            @include('site.partials.newsletter', ['source' => 'tool'])

            @if ($relatedPosts->isNotEmpty())
                <section class="mt-10" aria-labelledby="guides-lies">
                    <h2 id="guides-lies" class="text-2xl font-bold tracking-tight text-stone-900">Guides pour aller plus loin</h2>
                    <ul class="mt-4 space-y-2">
                        @foreach ($relatedPosts as $related)
                            <li><a href="{{ $related->url() }}" class="font-medium text-amber-800 underline underline-offset-2 hover:text-amber-900">{{ $related->title }}</a></li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>
    </article>
</x-layouts.site>
