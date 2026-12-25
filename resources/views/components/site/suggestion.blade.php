@props(['phrase', 'url', 'clickUrl', 'id', 'hideAction' => null, 'hidden' => false])

{{-- L'étape suivante. Le clic est compté par resources/js/tools/partage/suggestion.ts. --}}
<aside data-suggestion="{{ $id }}" data-click-url="{{ $clickUrl }}" @if ($hidden) hidden @endif
       class="flex flex-wrap items-center justify-between gap-x-6 gap-y-3 rounded-panel border border-rule bg-surface p-5 [&[hidden]]:hidden" aria-label="Et ensuite ?">
    <div class="min-w-0">
        <p class="text-[0.9375rem] text-muted">Et ensuite ?</p>
        <p class="mt-0.5 text-lg leading-snug font-semibold text-ink">{{ $phrase }}</p>
    </div>
    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ $url }}" data-suggestion-link class="btn-primary">J'y vais</a>
        @if ($hideAction)
            <form method="POST" action="{{ $hideAction }}">
                @csrf
                <button type="submit" class="btn-outline">Ne plus proposer</button>
            </form>
        @else
            <button type="button" data-suggestion-hide class="btn-outline">Ne plus proposer</button>
        @endif
    </div>
</aside>
