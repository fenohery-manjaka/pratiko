@props(['tool'])

<aside data-tool-callout class="not-prose my-10 flex flex-col gap-4 rounded-panel border border-rule bg-surface p-5 sm:flex-row sm:items-center sm:justify-between sm:gap-8 sm:p-7">
    <div class="min-w-0">
        <p class="eyebrow">Fais-le directement</p>
        <p class="mt-1 font-display text-xl leading-tight font-semibold tracking-[-0.02em] text-ink sm:text-2xl">{{ $tool->name }}</p>
        @if ($tool->summary)
            <p class="mt-1.5 text-base leading-relaxed text-muted">{{ $tool->summary }}</p>
        @endif
    </div>
    <a href="{{ route('tools.show', $tool) }}" class="btn-primary shrink-0">Ouvrir l'outil gratuit</a>
</aside>
