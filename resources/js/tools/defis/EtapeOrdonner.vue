<script setup lang="ts">
/** Geste « ordonner » : monter et descendre, au doigt comme au clavier. */
import { nextTick, ref } from 'vue';
import Blocs from './Blocs.vue';
import type { EtapeOrdonner, Reponse } from './types';

defineProps<{ etape: EtapeOrdonner; corrigee: boolean }>();

const reponse = defineModel<Reponse>({ required: true });
const annonce = ref('');
const liste = ref<HTMLOListElement>();

async function deplacer(rang: number, pas: 1 | -1): Promise<void> {
    const cible = rang + pas;
    const suite = [...reponse.value];
    [suite[rang], suite[cible]] = [suite[cible], suite[rang]];
    reponse.value = suite;
    annonce.value = `Déplacé en position ${cible + 1}.`;

    // Le bouton suit son élément : on peut appuyer plusieurs fois de suite.
    await nextTick();
    const boutons =
        liste.value?.children[cible]?.querySelectorAll<HTMLButtonElement>(
            'button',
        ) ?? [];
    const voulu = boutons[pas === -1 ? 0 : 1];
    (voulu?.disabled ? boutons[pas === -1 ? 1 : 0] : voulu)?.focus();
}
</script>

<template>
    <div class="space-y-4">
        <Blocs :blocs="etape.blocs" />
        <ol ref="liste" class="space-y-2">
            <li
                v-for="(element, rang) in reponse"
                :key="element"
                class="rounded-tool flex items-center gap-3 border p-2 pl-3.5"
                :class="
                    !corrigee
                        ? 'border-rule bg-white'
                        : element === rang
                          ? 'bg-accent-soft border-accent'
                          : 'border-alert bg-alert-soft'
                "
            >
                <span class="w-5 shrink-0 font-semibold text-muted">{{
                    rang + 1
                }}</span>
                <span class="min-w-0 flex-1 py-1.5">
                    <!-- HTML nettoyé par le serveur. -->
                    <span
                        class="prose-site block text-base! leading-normal!"
                        v-html="etape.elements[Number(element)]"
                    />
                    <span
                        v-if="corrigee && element !== rang"
                        class="text-alert mt-0.5 block text-[0.9375rem] font-semibold"
                        >Sa place : {{ Number(element) + 1 }}</span
                    >
                </span>
                <span v-if="!corrigee" class="flex shrink-0 gap-1">
                    <button
                        type="button"
                        class="rounded-tool border-field text-ink hover:border-ink disabled:border-rule size-11 cursor-pointer border text-lg disabled:cursor-default disabled:text-muted/50"
                        :disabled="rang === 0"
                        :aria-label="`Monter l’élément ${rang + 1}`"
                        @click="deplacer(rang, -1)"
                    >
                        ↑
                    </button>
                    <button
                        type="button"
                        class="rounded-tool border-field text-ink hover:border-ink disabled:border-rule size-11 cursor-pointer border text-lg disabled:cursor-default disabled:text-muted/50"
                        :disabled="rang === reponse.length - 1"
                        :aria-label="`Descendre l’élément ${rang + 1}`"
                        @click="deplacer(rang, 1)"
                    >
                        ↓
                    </button>
                </span>
            </li>
        </ol>
        <p class="sr-only" aria-live="polite">{{ annonce }}</p>
    </div>
</template>
