<script setup lang="ts">
/** Entrée du jeu : série, défi du jour, entraînement choisi, niveau par réflexe. */
import { computed, reactive } from 'vue';
import {
    defiDuJour,
    filtrer,
    mecanismesARevoir,
    niveaux,
    type Filtres,
    type Progression,
} from './progression';
import type { Catalogue, Entree, Option } from './types';

const props = defineProps<{
    catalogue: Catalogue;
    progression: Progression;
    maintenant: Date;
}>();

const emit = defineEmits<{ serie: [filtres: Filtres]; defi: [defi: Entree] }>();

const filtres = reactive<Required<Filtres>>({
    reflexe: null,
    type: null,
    techno: null,
    mecanisme: null,
    niveau: null,
});

const duJour = computed(() =>
    defiDuJour(props.catalogue.defis, props.maintenant),
);
const aRevoir = computed(
    () =>
        mecanismesARevoir(
            props.progression,
            props.maintenant,
            props.catalogue.defis,
        ).length,
);
const parReflexe = computed(() => niveaux(props.progression, props.catalogue));
const aJoue = computed(() => parReflexe.value.some((n) => n.joues > 0));
const trouves = computed(() => filtrer(props.catalogue, filtres).length);
const taille = computed(() =>
    Math.min(props.catalogue.serie, props.catalogue.defis.length),
);

const nomType = (cle: string) =>
    props.catalogue.types.find((t) => t.cle === cle)?.nom ?? cle;

/** Seulement les valeurs qui existent dans les défis publiés. */
function valeurs(champ: 'techno' | 'mecanisme'): Option[] {
    return [...new Set(props.catalogue.defis.map((d) => d[champ]))]
        .sort((a, b) => a.localeCompare(b, 'fr'))
        .map((v) => ({ cle: v, nom: v }));
}

const presents = (champ: 'type' | 'niveau', options: Option[]) =>
    options.filter((o) =>
        props.catalogue.defis.some((d) => d[champ] === o.cle),
    );

const listes = computed(() => [
    {
        champ: 'reflexe' as const,
        nom: 'Réflexe',
        options: props.catalogue.reflexes,
    },
    {
        champ: 'type' as const,
        nom: 'Type de défi',
        options: presents('type', props.catalogue.types),
    },
    { champ: 'techno' as const, nom: 'Techno', options: valeurs('techno') },
    {
        champ: 'mecanisme' as const,
        nom: 'Mécanisme',
        options: valeurs('mecanisme'),
    },
    {
        champ: 'niveau' as const,
        nom: 'Difficulté',
        options: presents('niveau', props.catalogue.niveaux),
    },
]);
</script>

<template>
    <div class="grid gap-8 lg:grid-cols-[1.4fr_1fr] lg:gap-12">
        <div class="min-w-0 space-y-8">
            <section class="rounded-panel bg-forest p-6 text-white sm:p-8">
                <h2
                    class="font-display text-2xl font-semibold sm:text-[1.75rem]"
                >
                    {{ taille }} défi{{ taille > 1 ? 's' : '' }}, quelques
                    minutes
                </h2>
                <p class="text-forest-muted mt-2">
                    {{
                        aRevoir > 0
                            ? `${aRevoir} mécanisme${aRevoir > 1 ? 's' : ''} à revoir aujourd’hui, on commence par là.`
                            : 'Du code écrit par une IA. À toi de dire ce qui tient et ce qui casse.'
                    }}
                </p>
                <button
                    type="button"
                    class="btn-light mt-5 min-h-12 w-full sm:w-auto"
                    @click="emit('serie', {})"
                >
                    Jouer une série
                </button>
            </section>

            <section
                v-if="duJour"
                class="rounded-panel border-rule flex flex-wrap items-center justify-between gap-4 border p-5"
            >
                <div class="min-w-0">
                    <p class="eyebrow">Le défi du jour</p>
                    <h2 class="text-ink mt-0.5 text-xl font-semibold">
                        {{ duJour.titre }}
                    </h2>
                    <p class="mt-0.5 text-muted">
                        {{ nomType(duJour.type) }} · {{ duJour.techno }}
                    </p>
                </div>
                <button
                    type="button"
                    class="btn-outline"
                    @click="emit('defi', duJour)"
                >
                    {{
                        progression.defis[duJour.slug]
                            ? 'Le rejouer'
                            : 'Le jouer'
                    }}
                </button>
            </section>

            <section>
                <h2 class="text-ink text-xl font-semibold">
                    Choisir mon entraînement
                </h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <label
                        v-for="liste in listes"
                        :key="liste.champ"
                        class="block min-w-0"
                    >
                        <span class="field-label">{{ liste.nom }}</span>
                        <select v-model="filtres[liste.champ]" class="field">
                            <option :value="null">Tous</option>
                            <option
                                v-for="o in liste.options"
                                :key="o.cle"
                                :value="o.cle"
                            >
                                {{ o.nom }}
                            </option>
                        </select>
                    </label>
                </div>
                <div class="mt-5 flex flex-wrap items-center gap-4">
                    <button
                        type="button"
                        class="btn-outline disabled:border-rule min-h-12 disabled:cursor-not-allowed disabled:text-muted"
                        :disabled="trouves === 0"
                        @click="emit('serie', { ...filtres })"
                    >
                        M’entraîner
                    </button>
                    <p class="text-muted" aria-live="polite">
                        {{
                            trouves === 0
                                ? 'Aucun défi avec ces choix. Enlève un filtre.'
                                : `${trouves} défi${trouves > 1 ? 's' : ''} disponible${trouves > 1 ? 's' : ''}`
                        }}
                    </p>
                </div>
            </section>
        </div>

        <section class="min-w-0">
            <h2 class="text-ink text-xl font-semibold">Mes réflexes</h2>
            <p v-if="!aJoue" class="mt-2 text-muted">
                Ton niveau apparaîtra ici après ton premier défi.
            </p>
            <dl class="border-rule mt-4 border-t">
                <div
                    v-for="n in parReflexe"
                    :key="n.cle"
                    class="border-rule border-b py-3.5"
                >
                    <div class="flex items-baseline justify-between gap-4">
                        <dt class="text-ink font-semibold">{{ n.nom }}</dt>
                        <dd class="text-right text-[0.9375rem] text-muted">
                            {{
                                n.joues === 0
                                    ? 'pas encore joué'
                                    : `${n.reussis} réussi${n.reussis > 1 ? 's' : ''} sur ${n.joues} joué${n.joues > 1 ? 's' : ''}`
                            }}
                        </dd>
                    </div>
                    <div
                        class="bg-rule mt-2 h-1.5 overflow-hidden rounded-full"
                        aria-hidden="true"
                    >
                        <div
                            class="h-full rounded-full bg-accent"
                            :style="{
                                width: `${n.joues === 0 ? 0 : (100 * n.reussis) / n.joues}%`,
                            }"
                        />
                    </div>
                </div>
            </dl>
            <slot />
        </section>
    </div>
</template>
