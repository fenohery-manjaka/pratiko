@props(['href', 'kind'])

{{-- Ligne d'un domaine sur l'accueil : le titre, puis sa nature (outil ou guide). --}}
<a href="{{ $href }}" class="flex min-h-11 items-baseline justify-between gap-4 border-t border-rule py-2.5 hover:text-accent">
    <span>{{ $slot }}</span>
    <span class="shrink-0 text-sm text-muted">{{ $kind }}</span>
</a>
