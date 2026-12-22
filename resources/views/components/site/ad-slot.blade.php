@props(['name'])

@inject('settings', 'App\Services\SiteSettings')

@php
    $client = $settings->get('adsense_client');
    $slot = ($settings->get('adsense_slots') ?? [])[$name] ?? null;
@endphp

{{-- Emplacement AdSense : hauteur réservée pour éviter le décalage de mise en page ; rien tant qu'AdSense n'est pas réglé. --}}
@if ($client && $slot)
    @once
        @push('ads')
            <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ urlencode($client) }}" crossorigin="anonymous"></script>
        @endpush
    @endonce

    <aside class="my-10 min-h-[280px] overflow-hidden border-y border-rule py-3" aria-label="Publicité">
        <p class="mb-1.5 text-center text-xs text-muted">Publicité</p>
        <ins class="adsbygoogle block min-h-[250px]"
             data-ad-client="{{ $client }}"
             data-ad-slot="{{ $slot }}"
             data-ad-format="auto"
             data-full-width-responsive="true"></ins>
        <script>(window.adsbygoogle = window.adsbygoogle || []).push({});</script>
    </aside>
@endif
