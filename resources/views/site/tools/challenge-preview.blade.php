<x-layouts.site :seo="$seo">
    <x-slot:head>
        @vite(config('pratiko.tool_components.defis.entry'))
    </x-slot:head>

    <div class="site-container max-w-4xl pt-6 pb-20 sm:pt-10">
        <p class="rounded-panel bg-warn-soft p-4 text-ink">
            Aperçu : tes réponses ne sont pas comptées.
            <a href="{{ route('admin.challenges.edit', $challenge) }}" class="link-accent">Revenir à la fiche</a>
        </p>
        <div id="outil-defis" class="mt-7 min-h-[30rem]" data-apercu="{{ json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE) }}"></div>
    </div>
</x-layouts.site>
