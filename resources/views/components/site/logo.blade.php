@props(['name', 'dark' => false])

{{-- Logo : une coche (problème réglé), puis le nom du site. --}}
<span {{ $attributes->class(['inline-flex items-center gap-2.5 font-display leading-none font-semibold tracking-[-0.025em]', 'text-white' => $dark, 'text-ink' => ! $dark]) }}>
    <svg aria-hidden="true" viewBox="0 0 25 20" @class(['h-[0.83em] w-auto shrink-0', 'text-accent-light' => $dark, 'text-accent' => ! $dark]) fill="none">
        <path d="M2 10.5 9 17 23 2" stroke="currentColor" stroke-width="3.6" />
    </svg>
    <span>{{ $name }}</span>
</span>
