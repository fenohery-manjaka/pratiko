{{-- Liste paginée d'articles : en première page, le plus récent est mis à la une. --}}
@php
    $featured = $posts->onFirstPage() ? $posts->first() : null;
    $others = $featured ? $posts->getCollection()->skip(1) : $posts->getCollection();
@endphp

@if ($featured)
    <div class="mt-9 max-w-3xl sm:mt-12">
        <x-site.post-card :post="$featured" variant="feature" heading-level="h2" :eager="true" />
    </div>
@endif

@if ($others->isNotEmpty())
    <ul @class(['grid gap-x-10 gap-y-10 sm:grid-cols-2 lg:grid-cols-3', 'mt-12 sm:mt-16' => $featured, 'mt-10' => ! $featured])>
        @foreach ($others as $post)
            <li><x-site.post-card :post="$post" heading-level="h2" /></li>
        @endforeach
    </ul>
@endif

<x-site.pagination :paginator="$posts" />
