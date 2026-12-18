@props(['tool'])

<aside data-tool-callout class="not-prose my-8 rounded-xl border border-amber-200 bg-amber-50 p-5">
    <p class="text-sm font-semibold uppercase tracking-wide text-amber-800">Calcule-le directement</p>
    <p class="mt-1 text-lg font-bold text-stone-900">{{ $tool->name }}</p>
    @if ($tool->summary)
        <p class="mt-1 text-stone-700">{{ $tool->summary }}</p>
    @endif
    <a href="{{ route('tools.show', $tool) }}" class="mt-3 inline-flex rounded-lg bg-amber-700 px-4 py-2.5 font-semibold text-white no-underline hover:bg-amber-800">
        Ouvrir le calculateur gratuit
    </a>
</aside>
