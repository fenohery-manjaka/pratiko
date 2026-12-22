@props(['label'])

{{-- Page courte d'état (message envoyé, inscription, désinscription) : étiquette, titre, texte et actions. --}}
<section class="site-container py-12 sm:py-24">
    <div class="max-w-2xl">
        <p class="eyebrow">{{ $label }}</p>
        {{ $slot }}
    </div>
</section>
