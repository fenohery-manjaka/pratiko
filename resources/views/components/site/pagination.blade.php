@props(['paginator'])

@if ($paginator->hasPages())
    <nav aria-label="Pagination" class="mt-10 flex items-center justify-between gap-4 text-sm font-semibold">
        @if ($paginator->onFirstPage())
            <span class="rounded-lg border border-stone-200 px-4 py-2.5 text-stone-400">← Plus récents</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-stone-800 hover:border-amber-700">← Plus récents</a>
        @endif

        <span class="text-stone-600">Page {{ $paginator->currentPage() }} sur {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-stone-800 hover:border-amber-700">Plus anciens →</a>
        @else
            <span class="rounded-lg border border-stone-200 px-4 py-2.5 text-stone-400">Plus anciens →</span>
        @endif
    </nav>
@endif
