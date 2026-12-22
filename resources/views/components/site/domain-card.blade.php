@props(['name', 'tools', 'posts', 'url' => null, 'intro' => '', 'alone' => false])

{{-- Un domaine sur l'accueil : son nom, une phrase, ses outils puis ses guides. $alone : seul de sa section, il s'étale sur la largeur. --}}
<li data-home-domain @class(['border-t-2 border-ink pt-5', 'md:grid md:grid-cols-[1fr_1.35fr] md:gap-14' => $alone])>
    <div>
        <h3 class="font-display text-2xl leading-tight font-semibold tracking-[-0.02em]">
            @if ($url)
                <a href="{{ $url }}" class="inline-flex min-h-11 items-center hover:text-accent hover:underline hover:underline-offset-4">{{ $name }}</a>
            @else
                <span class="inline-flex min-h-11 items-center">{{ $name }}</span>
            @endif
        </h3>
        @if ($intro !== '')
            <p class="mt-1 text-muted">{{ $intro }}</p>
        @endif
    </div>
    <ul @class(['mt-4', 'md:mt-0 md:[&>li:first-child>a]:border-t-0' => $alone])>
        @foreach ($tools as $tool)
            <li><x-site.domain-link :href="route('tools.show', $tool)" kind="Outil">{{ $tool->name }}</x-site.domain-link></li>
        @endforeach
        @foreach ($posts as $post)
            <li><x-site.domain-link :href="$post->url()" kind="Guide">{{ $post->title }}</x-site.domain-link></li>
        @endforeach
    </ul>
</li>
