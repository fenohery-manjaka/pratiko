@props(['id', 'href' => null, 'linkLabel' => null])

{{-- Titre de section, avec un lien « tout voir » facultatif. --}}
<div {{ $attributes->class('flex flex-wrap items-end justify-between gap-x-8 gap-y-1') }}>
    <h2 id="{{ $id }}" class="title-md">{{ $slot }}</h2>
    @if ($href)
        <a href="{{ $href }}" class="link-arrow">{{ $linkLabel }} <x-site.arrow /></a>
    @endif
</div>
