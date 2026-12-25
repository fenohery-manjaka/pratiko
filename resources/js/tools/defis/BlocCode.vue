<script setup lang="ts">
/** Code avec numéros de ligne. En mode interactif, chaque ligne se touche. */
import type { BlocCode } from './types';

export type EtatLigne = 'choisie' | 'trouvee' | 'oubliee' | 'fausse';

const props = defineProps<{
    bloc: BlocCode;
    interactif?: boolean;
    /** État des lignes marquées, par numéro. */
    etats?: Record<number, EtatLigne>;
}>();

const emit = defineEmits<{ toucher: [ligne: number] }>();

const MENTIONS: Record<EtatLigne, string> = {
    choisie: 'choisie',
    trouvee: 'problème trouvé',
    oubliee: 'problème oublié',
    fausse: 'fausse alerte',
};

const FONDS: Record<EtatLigne, string> = {
    choisie: 'bg-warn-soft shadow-[inset_4px_0_0_var(--color-warn)]',
    trouvee: 'bg-accent-soft shadow-[inset_4px_0_0_var(--color-accent)]',
    oubliee: 'bg-warn-soft shadow-[inset_4px_0_0_var(--color-warn)]',
    fausse: 'bg-alert-soft shadow-[inset_4px_0_0_var(--color-alert)]',
};

function fond(ligne: string, numero: number): string {
    const etat = props.etats?.[numero];

    if (etat) {
        return FONDS[etat];
    }

    if (props.bloc.langage === 'diff' && ligne.startsWith('+')) {
        return 'bg-accent-soft/60';
    }

    return props.bloc.langage === 'diff' && ligne.startsWith('-')
        ? 'bg-alert-soft/60 text-muted'
        : '';
}
</script>

<template>
    <figure
        class="rounded-tool border-rule overflow-hidden border bg-white"
        translate="no"
    >
        <figcaption
            v-if="bloc.fichier"
            class="border-rule bg-surface border-b px-3.5 py-2 text-sm break-all text-muted"
        >
            {{ bloc.fichier }}
        </figcaption>
        <div
            class="overflow-x-auto py-2"
            tabindex="0"
            role="group"
            :aria-label="bloc.fichier ?? 'Code'"
        >
            <div
                class="w-max min-w-full font-mono text-[0.8125rem] leading-6 sm:text-sm"
            >
                <component
                    :is="interactif ? 'button' : 'div'"
                    v-for="(ligne, i) in bloc.lignes"
                    :key="i"
                    :type="interactif ? 'button' : undefined"
                    :aria-pressed="
                        interactif ? etats?.[i + 1] !== undefined : undefined
                    "
                    class="text-ink flex w-full items-center text-left whitespace-pre"
                    :class="[
                        fond(ligne, i + 1),
                        interactif &&
                            'hover:bg-surface min-h-9 cursor-pointer sm:min-h-7',
                    ]"
                    @click="interactif && emit('toucher', i + 1)"
                >
                    <span
                        class="w-10 shrink-0 pr-3 text-right text-muted select-none"
                        >{{ i + 1 }}</span
                    >
                    <span class="pr-5">{{ ligne || ' ' }}</span>
                    <span v-if="etats?.[i + 1]" class="sr-only">
                        ({{ MENTIONS[etats[i + 1]] }})
                    </span>
                </component>
            </div>
        </div>
    </figure>
</template>
