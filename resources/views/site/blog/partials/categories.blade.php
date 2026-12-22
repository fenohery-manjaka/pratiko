{{-- Onglets des catégories du blog. $current : la catégorie affichée, ou null sur la page du blog. --}}
@isset($categories)
    @if ($categories->isNotEmpty())
        <nav aria-label="Catégories" class="mt-8 border-b border-rule">
            <ul class="-mb-px flex gap-6 overflow-x-auto">
                <li>
                    <a href="{{ route('blog.index') }}"
                       @class(['flex min-h-12 items-center border-b-2 whitespace-nowrap', 'border-accent font-semibold text-ink' => $current === null, 'border-transparent text-muted hover:text-ink' => $current !== null])
                       @if ($current === null && request()->integer('page', 1) <= 1) aria-current="page" @endif>Tous les guides</a>
                </li>
                @foreach ($categories as $category)
                    <li>
                        <a href="{{ $category->url() }}"
                           @class(['flex min-h-12 items-center border-b-2 whitespace-nowrap', 'border-accent font-semibold text-ink' => $current?->is($category), 'border-transparent text-muted hover:text-ink' => ! $current?->is($category)])
                           @if ($current?->is($category)) aria-current="page" @endif>{{ $category->name }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>
    @endif
@endisset
