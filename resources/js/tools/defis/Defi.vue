<script setup lang="ts">
/** Joue un défi, étape par étape, puis explique. Ne connaît aucun type précis. */
import { computed, nextTick, ref } from 'vue';
import Blocs from './Blocs.vue';
import { COMPOSANTS } from './composants';
import { corriger, preparer, prete, type Correction } from './correction';
import Signaler from './Signaler.vue';
import type { Defi, Regles } from './types';

const props = defineProps<{
    defi: Defi;
    regles: Regles;
    /** Lien à partager ; absent dans l'aperçu de l'administration. */
    lien?: string;
    libelleSuite?: string;
}>();

const emit = defineEmits<{ termine: [reussi: boolean]; suite: [] }>();

const type = computed(() =>
    props.regles.types.find((t) => t.cle === props.defi.type),
);
const niveau = computed(
    () => props.regles.niveaux.find((n) => n.cle === props.defi.niveau)?.nom,
);

const departs = props.defi.etapes.map((etape) =>
    preparer(etape, type.value?.melanger ?? false, Math.random),
);
const reponses = ref(departs.map((d) => d.reponse));
const corrections = ref<Correction[]>([]);
const etape = ref(0);

const courante = computed(() => props.defi.etapes[etape.value]);
const correction = computed<Correction | undefined>(
    () => corrections.value[etape.value],
);
const derniere = computed(() => etape.value === props.defi.etapes.length - 1);
const fini = computed(() => derniere.value && correction.value !== undefined);
const reussi = computed(() => corrections.value.every((c) => c.juste));

const resultat = ref<HTMLElement>();
const titreEtape = ref<HTMLElement>();
const copie = ref(false);

async function valider(): Promise<void> {
    corrections.value.push(
        corriger(courante.value, reponses.value[etape.value]),
    );

    if (fini.value) {
        emit('termine', reussi.value);
    }

    await nextTick();
    resultat.value?.focus();
}

async function continuer(): Promise<void> {
    etape.value += 1;
    await nextTick();
    titreEtape.value?.focus();
}

async function partager(): Promise<void> {
    if (!props.lien) {
        return;
    }

    try {
        if (navigator.share && matchMedia('(pointer: coarse)').matches) {
            await navigator.share({ title: props.defi.titre, url: props.lien });

            return;
        }

        await navigator.clipboard.writeText(props.lien);
        copie.value = true;
    } catch {
        // Partage annulé ou presse-papiers interdit : le lien reste affiché dessous.
    }
}
</script>

<template>
    <article class="min-w-0">
        <p class="eyebrow">
            {{ type?.nom
            }}<span class="font-normal text-muted">
                · {{ defi.techno
                }}{{ defi.version ? ` ${defi.version}` : '' }} ·
                {{ niveau }}</span
            >
        </p>
        <h2 class="title-sm mt-1">{{ defi.titre }}</h2>
        <p v-if="type" class="mt-2 text-muted">{{ type.consigne }}</p>

        <Blocs class="mt-5" :blocs="defi.contexte" />

        <h3
            v-if="defi.etapes.length > 1"
            ref="titreEtape"
            tabindex="-1"
            class="text-ink mt-7 text-lg font-semibold outline-none"
        >
            Étape {{ etape + 1 }} sur {{ defi.etapes.length }}
        </h3>
        <component
            :is="COMPOSANTS[courante.geste]"
            :key="etape"
            v-model="reponses[etape]"
            class="mt-5"
            :etape="courante"
            v-bind="
                courante.geste === 'choisir'
                    ? { positions: departs[etape].positions }
                    : {}
            "
            :corrigee="correction !== undefined"
        />

        <button
            v-if="!correction"
            type="button"
            class="btn-primary disabled:border-rule disabled:bg-rule mt-6 min-h-12 w-full disabled:cursor-not-allowed disabled:text-muted sm:w-auto"
            :disabled="!prete(reponses[etape])"
            @click="valider"
        >
            Valider ma réponse
        </button>

        <div
            v-else
            ref="resultat"
            tabindex="-1"
            class="rounded-panel mt-6 p-4 outline-none"
            :class="correction.juste ? 'bg-accent-soft' : 'bg-alert-soft'"
        >
            <p class="text-ink text-lg font-semibold">
                {{ correction.juste ? 'Bien vu.' : 'Raté.' }}
                <span v-if="correction.message" class="font-normal">{{
                    correction.message
                }}</span>
            </p>
            <button
                v-if="!derniere"
                type="button"
                class="btn-primary mt-3"
                @click="continuer"
            >
                Étape suivante
            </button>
        </div>

        <div v-if="fini" class="mt-8 space-y-8">
            <section>
                <h3 class="text-ink text-xl font-semibold">Pourquoi</h3>
                <Blocs class="mt-3" :blocs="defi.explication" />
            </section>
            <section v-if="defi.correction.length">
                <h3 class="text-ink text-xl font-semibold">
                    Le code qui tient
                </h3>
                <Blocs class="mt-3" :blocs="defi.correction" />
            </section>
            <section class="border-l-[3px] border-accent pl-4">
                <h3 class="font-semibold text-muted">À retenir</h3>
                <!-- HTML nettoyé par le serveur. -->
                <p
                    class="prose-site mt-1 font-semibold"
                    v-html="defi.aRetenir"
                />
            </section>
            <details v-if="defi.preuve.length">
                <summary
                    class="inline-flex min-h-11 cursor-pointer items-center font-semibold text-accent"
                >
                    Comment on l’a vérifié
                </summary>
                <Blocs class="mt-2" :blocs="defi.preuve" />
            </details>

            <div class="flex flex-wrap items-center gap-3">
                <button
                    type="button"
                    class="btn-primary min-h-12"
                    @click="emit('suite')"
                >
                    {{ libelleSuite ?? 'Rejouer' }}
                </button>
                <button
                    v-if="lien"
                    type="button"
                    class="btn-outline min-h-12"
                    @click="partager"
                >
                    {{ copie ? 'Lien copié' : 'Envoyer ce défi à un collègue' }}
                </button>
            </div>
            <Signaler v-if="lien" :slug="defi.slug" :raisons="regles.raisons" />
        </div>
    </article>
</template>
