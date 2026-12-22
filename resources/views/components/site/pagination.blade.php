@props(['paginator'])

@if ($paginator->hasPages())
    <nav aria-label="Pagination" class="mt-12 flex items-center justify-between gap-3 border-t border-rule pt-6">
        @if ($paginator->onFirstPage())
            <span aria-hidden="true" class="btn-outline cursor-default border-rule text-muted hover:border-rule">← Plus récents</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn-outline">← Plus récents</a>
        @endif

        <span class="text-center text-[0.9375rem] text-muted">Page {{ $paginator->currentPage() }} sur {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn-outline">Plus anciens →</a>
        @else
            <span aria-hidden="true" class="btn-outline cursor-default border-rule text-muted hover:border-rule">Plus anciens →</span>
        @endif
    </nav>
@endif
