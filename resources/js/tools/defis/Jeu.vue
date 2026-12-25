<script setup lang="ts">
/** Enchaîne accueil, défis et bilan. Les règles sont dans progression.ts. */
import { computed, nextTick, onMounted, ref, shallowRef } from 'vue';
import { answer, index, show } from '@/routes/challenges';
import { demander, signaler } from '../partage/requete';
import { Sauvegarde } from '../partage/sauvegarde';
import {
    choisirSuggestion,
    estMasquee,
    masquer,
    type Suggestion,
} from '../partage/suggestion';
import Accueil from './Accueil.vue';
import DefiJoue from './Defi.vue';
import Encart from './Encart.vue';
import {
    composerSerie,
    enregistrer,
    fusionner,
    lireProgression,
    progressionVide,
    resumer,
    type Filtres,
} from './progression';
import type { Catalogue, Defi, Entree } from './types';

const props = defineProps<{
    sauvegardeUrl: string;
    connexionUrl: string;
    usageUrl: string;
    suggestions: Suggestion[];
}>();

/** Le compte n'est proposé qu'à quelqu'un qui a déjà quelque chose à garder. */
const DEFIS_AVANT_COMPTE = 5;

type Resultat = { defi: Entree; reussi: boolean };

const sauvegarde = new Sauvegarde({
    cle: 'pratiko:defis',
    url: props.sauvegardeUrl,
    vide: progressionVide,
    lire: lireProgression,
    fusionner,
    resumer: (progression) =>
        resumer(progression, new Date(), catalogue.value?.defis ?? []),
});

const ecran = ref<'attente' | 'panne' | 'accueil' | 'defi' | 'bilan'>(
    'attente',
);
const catalogue = shallowRef<Catalogue>();
const progression = shallowRef(sauvegarde.locale());
const connecte = ref(false);
const aReconnecter = ref(false);
const maintenant = ref(new Date());
const serie = shallowRef<Entree[]>([]);
const rang = ref(0);
const partie = ref(0);
const defi = shallowRef<Defi>();
const resultats = ref<Resultat[]>([]);
const avis = ref('');
const racine = ref<HTMLElement>();
let filtresEnCours: Filtres = {};
let reessayer: () => Promise<void> = ouvrir;
let usageEnvoye = false;

const reussis = computed(() => resultats.value.filter((r) => r.reussi).length);
const aGarder = computed(
    () => Object.keys(progression.value.defis).length >= DEFIS_AVANT_COMPTE,
);
const masquees = ref(0);
const proposerCompte = computed(() => {
    void masquees.value;

    return (
        !connecte.value &&
        !aReconnecter.value &&
        aGarder.value &&
        !estMasquee('compte')
    );
});
const suggestion = computed(() => {
    // Relu quand on masque : la liste des masquées vit dans le navigateur.
    void masquees.value;

    return choisirSuggestion(
        props.suggestions,
        resultats.value.filter((r) => !r.reussi).map((r) => r.defi.mecanisme),
        estMasquee,
    );
});
const lien = computed(() => {
    const url = new URL(window.location.href);
    url.search = '';
    url.hash = '';
    url.searchParams.set('defi', defi.value?.slug ?? '');

    return url.href;
});

onMounted(ouvrir);

type Recu<T> = { corps: T | null; absent: boolean };

async function charger<T>(url: string): Promise<Recu<T>> {
    try {
        const { statut, corps } = await demander(url);

        return {
            corps: statut === 200 ? (corps as T) : null,
            absent: statut === 404,
        };
    } catch {
        return { corps: null, absent: false };
    }
}

/** L'état du compte n'est pas réactif : on le relit après chaque échange. */
function suivreCompte(): void {
    connecte.value = sauvegarde.connecte;
    aReconnecter.value = sauvegarde.aReconnecter;
}

function refuserCompte(): void {
    masquer('compte');
    masquees.value += 1;
}

function tomberEnPanne(suite: () => Promise<void>): void {
    reessayer = suite;
    ecran.value = 'panne';
}

async function ouvrir(): Promise<void> {
    ecran.value = 'attente';
    const [{ corps: recu }, synchronisee] = await Promise.all([
        charger<Catalogue>(index.url()),
        sauvegarde.synchroniser(),
    ]);

    if (!recu) {
        tomberEnPanne(ouvrir);

        return;
    }

    catalogue.value = recu;
    progression.value = synchronisee;
    suivreCompte();

    const slug = new URLSearchParams(window.location.search).get('defi');
    const demande = recu.defis.find((d) => d.slug === slug);

    if (demande) {
        await jouer([demande]);

        return;
    }

    if (slug) {
        avis.value = 'Ce défi n’est plus disponible. En voici d’autres.';
    }

    ecran.value = 'accueil';
}

async function jouerSerie(filtres: Filtres): Promise<void> {
    if (!catalogue.value) {
        return;
    }

    filtresEnCours = filtres;
    await jouer(
        composerSerie(
            catalogue.value,
            progression.value,
            new Date(),
            filtres,
            Math.random,
        ),
    );
}

async function jouer(defis: Entree[]): Promise<void> {
    if (defis.length === 0) {
        return;
    }

    avis.value = '';
    serie.value = defis;
    rang.value = 0;
    resultats.value = [];
    await montrer();
}

async function montrer(): Promise<void> {
    const demande = serie.value[rang.value];
    const { corps: recu, absent } = await charger<Defi>(show.url(demande.slug));

    if (absent) {
        await retirer(demande);

        return;
    }

    if (!recu) {
        tomberEnPanne(montrer);

        return;
    }

    defi.value = recu;
    partie.value += 1;
    ecran.value = 'defi';
    await remonter();
}

/** Défi dépublié pendant la partie : on passe au suivant sans bloquer le joueur. */
async function retirer(retire: Entree): Promise<void> {
    const sauf = (defis: Entree[]) =>
        defis.filter((d) => d.slug !== retire.slug);

    if (catalogue.value) {
        catalogue.value = {
            ...catalogue.value,
            defis: sauf(catalogue.value.defis),
        };
    }

    serie.value = sauf(serie.value);

    if (rang.value < serie.value.length) {
        await montrer();
    } else if (resultats.value.length > 0) {
        ecran.value = 'bilan';
        await remonter();
    } else {
        avis.value = 'Ce défi n’est plus disponible. En voici d’autres.';
        await revenir();
    }
}

async function terminer(reussi: boolean): Promise<void> {
    const joue = defi.value;

    if (!joue || !catalogue.value) {
        return;
    }

    // Seule la première réponse compte : on y répond sans connaître la solution.
    if (!progression.value.defis[joue.slug]) {
        signaler(answer.url(joue.slug), { reussi });
    }

    if (!usageEnvoye) {
        usageEnvoye = true;
        signaler(props.usageUrl);
    }

    resultats.value.push({ defi: joue, reussi });
    progression.value = enregistrer(
        progression.value,
        joue,
        reussi,
        new Date(),
        catalogue.value.revisions,
    );
    const recue = await sauvegarde.enregistrer(progression.value);
    // Une autre réponse a pu partir pendant l'envoi : on garde les deux.
    progression.value = fusionner(progression.value, recue);
    suivreCompte();
}

async function suivant(): Promise<void> {
    if (rang.value < serie.value.length - 1) {
        rang.value += 1;
        await montrer();

        return;
    }

    ecran.value = 'bilan';
    await remonter();
}

async function revenir(): Promise<void> {
    maintenant.value = new Date();
    ecran.value = 'accueil';
    await remonter();
}

/** Le haut de l'écran suivant est toujours visible, et annoncé au lecteur d'écran. */
async function remonter(): Promise<void> {
    await nextTick();
    racine.value?.focus({ preventScroll: true });
    racine.value?.scrollIntoView({ block: 'start' });
}
</script>

<template>
    <div
        ref="racine"
        tabindex="-1"
        class="scroll-mt-20 outline-none"
        :aria-busy="ecran === 'attente'"
    >
        <p v-if="ecran === 'attente'" class="empty-note mt-0!" role="status">
            Les défis arrivent…
        </p>

        <div
            v-else-if="ecran === 'panne'"
            class="empty-note mt-0!"
            role="alert"
        >
            <p>
                Impossible de charger les défis. Vérifie ta connexion ; ta
                progression est gardée.
            </p>
            <div class="mt-4 flex flex-wrap justify-center gap-3">
                <button type="button" class="btn-primary" @click="reessayer()">
                    Réessayer
                </button>
                <button
                    v-if="catalogue"
                    type="button"
                    class="btn-outline"
                    @click="revenir"
                >
                    Tous les défis
                </button>
            </div>
        </div>

        <template v-else-if="ecran === 'accueil' && catalogue">
            <p v-if="avis" class="rounded-panel bg-warn-soft text-ink mb-6 p-4">
                {{ avis }}
            </p>
            <p v-if="catalogue.defis.length === 0" class="empty-note mt-0!">
                Les premiers défis arrivent bientôt.
            </p>
            <Accueil
                v-else
                :catalogue="catalogue"
                :progression="progression"
                :maintenant="maintenant"
                @serie="jouerSerie"
                @defi="jouer([$event])"
            >
                <p class="mt-5 text-[0.9375rem] text-muted">
                    <template v-if="connecte">
                        Progression gardée dans ton compte.
                    </template>
                    <template v-else-if="aReconnecter">
                        Tu es déconnecté.
                        <a :href="connexionUrl" class="link-accent"
                            >Reconnecte-toi</a
                        >
                        pour retrouver la progression de ton compte.
                    </template>
                    <template v-else>
                        Progression gardée dans ce navigateur.
                        <a
                            v-if="aGarder"
                            :href="connexionUrl"
                            class="link-accent"
                            >La retrouver partout</a
                        >
                    </template>
                </p>
            </Accueil>
        </template>

        <div
            v-else-if="ecran === 'defi' && defi && catalogue"
            class="max-w-3xl"
        >
            <div class="mb-5 flex items-center justify-between gap-4">
                <p class="text-[0.9375rem] font-semibold text-muted">
                    {{
                        serie.length > 1
                            ? `Défi ${rang + 1} sur ${serie.length}`
                            : 'Un défi'
                    }}
                </p>
                <button
                    type="button"
                    class="hover:text-ink min-h-11 cursor-pointer text-[0.9375rem] text-muted underline underline-offset-4"
                    @click="revenir"
                >
                    Tous les défis
                </button>
            </div>
            <DefiJoue
                :key="partie"
                :defi="defi"
                :regles="catalogue"
                :lien="lien"
                :libelle-suite="
                    rang < serie.length - 1
                        ? 'Défi suivant'
                        : 'Voir mon résultat'
                "
                @termine="terminer"
                @suite="suivant"
            />
        </div>

        <div v-else-if="ecran === 'bilan'" class="max-w-3xl space-y-8">
            <section>
                <h2 class="title-md">
                    {{ reussis }} sur {{ resultats.length }}
                </h2>
                <p class="mt-2 text-muted">
                    {{
                        reussis === resultats.length
                            ? 'Rien ne t’a échappé.'
                            : 'Ce que tu as raté reviendra demain, puis de moins en moins souvent.'
                    }}
                </p>
                <ul class="border-ink mt-5 border-t-2">
                    <li
                        v-for="r in resultats"
                        :key="r.defi.slug"
                        class="border-rule flex items-center justify-between gap-4 border-b py-3.5"
                    >
                        <span class="min-w-0">
                            <span class="text-ink block font-semibold">{{
                                r.defi.titre
                            }}</span>
                            <span class="text-[0.9375rem] text-muted">{{
                                r.defi.mecanisme
                            }}</span>
                        </span>
                        <span
                            class="shrink-0 font-semibold"
                            :class="r.reussi ? 'text-accent' : 'text-alert'"
                            >{{ r.reussi ? 'Réussi' : 'À revoir' }}</span
                        >
                    </li>
                </ul>
                <div class="mt-6 flex flex-wrap gap-3">
                    <button
                        type="button"
                        class="btn-primary min-h-12"
                        @click="jouerSerie(filtresEnCours)"
                    >
                        Jouer une autre série
                    </button>
                    <button
                        type="button"
                        class="btn-outline min-h-12"
                        @click="revenir"
                    >
                        Tous les défis
                    </button>
                </div>
            </section>

            <aside
                v-if="proposerCompte"
                class="rounded-panel bg-accent-soft p-5"
            >
                <h3 class="text-ink text-lg font-semibold">
                    Garde ta progression
                </h3>
                <p class="text-ink mt-1">
                    Elle est dans ce navigateur seulement. Avec ton e-mail, tu
                    la retrouves sur tous tes appareils. Sans mot de passe.
                </p>
                <div class="mt-4 flex flex-wrap gap-3">
                    <a :href="connexionUrl" class="btn-primary"
                        >Garder ma progression</a
                    >
                    <button
                        type="button"
                        class="btn-outline"
                        @click="refuserCompte"
                    >
                        Non merci
                    </button>
                </div>
            </aside>
            <Encart
                v-else-if="suggestion"
                :key="suggestion.id"
                :suggestion="suggestion"
                :connecte="connecte"
                @masquee="masquees += 1"
            />
        </div>
    </div>
</template>
