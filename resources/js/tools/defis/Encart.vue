<script setup lang="ts">
/** « Et ensuite ? » : une seule proposition, jamais deux. */
import { signaler } from '../partage/requete';
import { compterClic, masquer, type Suggestion } from '../partage/suggestion';

const props = defineProps<{ suggestion: Suggestion; connecte: boolean }>();
const emit = defineEmits<{ masquee: [] }>();

function cacher(): void {
    masquer(props.suggestion.id);

    if (props.connecte) {
        signaler(props.suggestion.masquerUrl);
    }

    emit('masquee');
}
</script>

<template>
    <aside
        class="rounded-panel border-rule bg-surface flex flex-wrap items-center justify-between gap-x-6 gap-y-3 border p-5"
        aria-label="Et ensuite ?"
    >
        <div class="min-w-0">
            <p class="text-[0.9375rem] text-muted">Et ensuite ?</p>
            <p class="text-ink mt-0.5 text-lg leading-snug font-semibold">
                {{ suggestion.phrase }}
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a
                :href="suggestion.url"
                class="btn-primary"
                @click="compterClic(suggestion)"
                >J’y vais</a
            >
            <button type="button" class="btn-outline" @click="cacher">
                Ne plus proposer
            </button>
        </div>
    </aside>
</template>
