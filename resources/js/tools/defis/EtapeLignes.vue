<script setup lang="ts">
/** Geste « lignes » : toucher les lignes fautives. */
import { computed } from 'vue';
import BlocCode, { type EtatLigne } from './BlocCode.vue';
import Blocs from './Blocs.vue';
import { estAttendue } from './correction';
import type { Bloc, EtapeLignes, Reponse } from './types';

const props = defineProps<{ etape: EtapeLignes; corrigee: boolean }>();

const reponse = defineModel<Reponse>({ required: true });

/** Chaque bloc de code garde son numéro, celui qu'emploie la fiche. */
const blocs = computed(() => {
    let numero = 0;

    return props.etape.blocs.map((bloc: Bloc) => ({
        bloc,
        numero: bloc.sorte === 'code' ? (numero += 1) : 0,
    }));
});

function toucher(bloc: number, ligne: number): void {
    const cle = `${bloc}:${ligne}`;
    reponse.value = reponse.value.includes(cle)
        ? reponse.value.filter((r) => r !== cle)
        : [...reponse.value, cle];
}

function etats(bloc: number, total: number): Record<number, EtatLigne> {
    const marques: Record<number, EtatLigne> = {};

    for (let ligne = 1; ligne <= total; ligne += 1) {
        const choisie = reponse.value.includes(`${bloc}:${ligne}`);

        if (!props.corrigee) {
            if (choisie) {
                marques[ligne] = 'choisie';
            }
        } else if (estAttendue(props.etape, bloc, ligne)) {
            marques[ligne] = plageTouchee(bloc, ligne) ? 'trouvee' : 'oubliee';
        } else if (choisie) {
            marques[ligne] = 'fausse';
        }
    }

    return marques;
}

/** Une ligne touchée suffit : tout le passage fautif est alors trouvé. */
function plageTouchee(bloc: number, ligne: number): boolean {
    return props.etape.attendu.some(
        (p) =>
            p.bloc === bloc &&
            ligne >= p.de &&
            ligne <= p.a &&
            reponse.value.some((r) => {
                const [b, l] = String(r).split(':').map(Number);

                return b === bloc && l >= p.de && l <= p.a;
            }),
    );
}
</script>

<template>
    <div class="space-y-4">
        <template v-for="({ bloc, numero }, i) in blocs" :key="i">
            <BlocCode
                v-if="bloc.sorte === 'code'"
                :bloc="bloc"
                :interactif="!corrigee"
                :etats="etats(numero, bloc.lignes.length)"
                @toucher="toucher(numero, $event)"
            />
            <Blocs v-else :blocs="[bloc]" />
        </template>
        <ul
            v-if="corrigee"
            class="flex flex-wrap gap-x-5 gap-y-1 text-[0.9375rem] text-muted"
        >
            <li class="flex items-center gap-2">
                <span class="size-3 rounded-sm bg-accent" />trouvé
            </li>
            <li class="flex items-center gap-2">
                <span class="bg-warn size-3 rounded-sm" />oublié
            </li>
            <li class="flex items-center gap-2">
                <span class="bg-alert size-3 rounded-sm" />fausse alerte
            </li>
        </ul>
        <p v-else class="text-[0.9375rem] text-muted" aria-live="polite">
            {{
                reponse.length === 0
                    ? 'Touche une ligne pour la marquer, touche-la encore pour l’enlever.'
                    : `${reponse.length} ligne${reponse.length > 1 ? 's marquées' : ' marquée'}.`
            }}
        </p>
    </div>
</template>
