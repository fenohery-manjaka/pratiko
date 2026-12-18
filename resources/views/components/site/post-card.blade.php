@props(['post'])

<article data-post-card class="flex h-full flex-col overflow-hidden rounded-xl border border-stone-200 bg-white">
    @if ($post->cover)
        <img src="{{ $post->cover->url('card') }}" alt="{{ $post->cover->alt }}"
             width="{{ $post->cover->variantWidth('card') }}" height="{{ $post->cover->variantHeight('card') }}"
             loading="lazy" decoding="async" class="aspect-[16/9] w-full object-cover">
    @endif
    <div class="flex flex-1 flex-col p-5">
        <p class="text-xs font-semibold uppercase tracking-wide text-amber-800">{{ $post->category->name }}</p>
        <h3 class="mt-1 text-lg font-bold leading-snug text-stone-900">
            <a href="{{ $post->url() }}" class="hover:text-amber-800">{{ $post->title }}</a>
        </h3>
        <p class="mt-2 flex-1 text-sm text-stone-700">{{ $post->excerpt }}</p>
    </div>
</article>
