@props(['seo'])

@inject('settings', 'App\Services\SiteSettings')

@php
    $siteName = $settings->get('site_name');
@endphp
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $seo->fullTitle($siteName) }}</title>
        <meta name="description" content="{{ $seo->metaDescription() }}">
        <link rel="canonical" href="{{ $seo->canonicalUrl() }}">
        @if ($seo->noindex)
            <meta name="robots" content="noindex, follow">
        @endif

        <meta property="og:type" content="{{ $seo->type }}">
        <meta property="og:site_name" content="{{ $siteName }}">
        <meta property="og:locale" content="fr_FR">
        <meta property="og:title" content="{{ $seo->fullTitle($siteName) }}">
        <meta property="og:description" content="{{ $seo->metaDescription() }}">
        <meta property="og:url" content="{{ $seo->canonicalUrl() }}">
        <meta name="twitter:card" content="{{ $seo->image ? 'summary_large_image' : 'summary' }}">
        @if ($seo->image)
            <meta property="og:image" content="{{ $seo->image }}">
            @if ($seo->imageWidth && $seo->imageHeight)
                <meta property="og:image:width" content="{{ $seo->imageWidth }}">
                <meta property="og:image:height" content="{{ $seo->imageHeight }}">
            @endif
        @endif

        @if ($verification = $settings->get('search_console_verification'))
            <meta name="google-site-verification" content="{{ $verification }}">
        @endif

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        <link rel="alternate" type="application/rss+xml" title="{{ $siteName }} : les guides" href="{{ route('blog.feed') }}">

        @fonts('figtree')
        @vite('resources/css/site.css')
        {{ $head ?? '' }}
        @stack('ads')

        @if ($seo->analytics && ($umamiUrl = $settings->get('umami_script_url')) && ($umamiId = $settings->get('umami_website_id')))
            <script defer src="{{ $umamiUrl }}" data-website-id="{{ $umamiId }}"></script>
        @endif

        <script type="application/ld+json">{!! \App\Support\StructuredData::toJson(\App\Support\StructuredData::graph($seo, $settings)) !!}</script>
    </head>
    <body class="flex min-h-screen flex-col bg-white font-sans text-ink antialiased">
        <a href="#contenu" class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:z-50 focus:rounded-tool focus:bg-accent focus:px-3 focus:py-2 focus:font-semibold focus:text-white">Aller au contenu</a>

        <x-site.header :site-name="$siteName" />

        <main id="contenu" class="flex-1">
            @if ($seo->breadcrumbs !== [])
                <x-site.breadcrumbs :items="$seo->breadcrumbs" />
            @endif

            {{ $slot }}
        </main>

        <x-site.footer :site-name="$siteName" :publisher="$settings->get('publisher_name')" :ads="(bool) $settings->get('adsense_client')" />

        {{ $scripts ?? '' }}
    </body>
</html>
