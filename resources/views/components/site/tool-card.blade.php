@props(['tool'])

<a href="{{ route('tools.show', $tool) }}" class="group block h-full rounded-xl border border-stone-200 bg-white p-5 transition hover:border-amber-700 hover:shadow-sm">
    <h3 class="text-lg font-bold text-stone-900 group-hover:text-amber-800">{{ $tool->name }}</h3>
    <p class="mt-2 text-stone-700">{{ $tool->seo_description }}</p>
    <span class="mt-3 inline-block text-sm font-semibold text-amber-800">Ouvrir le calculateur →</span>
</a>
