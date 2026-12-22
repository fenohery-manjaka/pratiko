@props(['tool'])

{{-- Ligne de la liste des outils : nom, résumé, action. --}}
<a href="{{ route('tools.show', $tool) }}" class="group flex flex-col gap-2 border-b border-rule py-6 sm:flex-row sm:items-center sm:justify-between sm:gap-10">
    <div class="max-w-2xl">
        <h2 class="font-display text-[1.375rem] leading-tight font-semibold tracking-[-0.02em] text-ink group-hover:text-accent sm:text-2xl">{{ $tool->name }}</h2>
        <p class="mt-1.5 text-muted">{{ $tool->summary ?: $tool->seo_description }}</p>
    </div>
    <span class="link-arrow">Ouvrir l'outil <x-site.arrow /></span>
</a>
