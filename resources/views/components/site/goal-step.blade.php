@props(['label', 'title', 'text' => null])

{{-- Une étape d'un besoin (l'outil, le guide, la formation), avec son action à droite. --}}
<li class="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-4 gap-y-1 py-4 sm:grid-cols-[6.5rem_minmax(0,1fr)_auto] sm:gap-x-6 sm:py-6">
    <span class="col-span-2 text-[0.9375rem] text-muted sm:col-span-1">{{ $label }}</span>
    <div>
        <h3 class="text-lg leading-snug font-semibold tracking-[-0.01em] sm:text-xl">{{ $title }}</h3>
        @if ($text)
            <p class="mt-0.5 text-base leading-snug text-muted">{{ $text }}</p>
        @endif
    </div>
    {{ $slot }}
</li>
