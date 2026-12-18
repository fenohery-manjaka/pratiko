<script setup lang="ts">
import { computed, onMounted, reactive, ref, watch } from 'vue';
import {
    BORNES,
    calculerEscalier,
    formater,
    nombrePositif,
    VALEURS_PAR_DEFAUT,
    type ChampEscalier,
} from './calcul';
import { construireProfil } from './profil';
import { lignesResultats } from './texte';

const props = defineProps<{
    usageUrl: string;
    csrfToken: string;
    nomSite: string;
}>();

type Valeurs = Record<ChampEscalier, string>;

/** Paramètres d'URL du lien de partage (gardés courts). */
const PARAMETRES: Record<ChampEscalier, string> = {
    hauteur: 'h',
    reculement: 'l',
    largeur: 'w',
    hauteurMarcheSouhaitee: 'mh',
    epaisseurMarche: 'e',
    tremie: 'tl',
    epaisseurPlancher: 'tf',
};

const valeurs = reactive<Valeurs>({
    hauteur: '',
    reculement: '',
    largeur: String(VALEURS_PAR_DEFAUT.largeur),
    hauteurMarcheSouhaitee: String(VALEURS_PAR_DEFAUT.hauteurMarcheSouhaitee),
    epaisseurMarche: String(VALEURS_PAR_DEFAUT.epaisseurMarche),
    tremie: '',
    epaisseurPlancher: '',
});

const optionsOuvertes = ref(false);
const messageAction = ref('');

const erreurs = computed<Partial<Record<ChampEscalier, string>>>(() => {
    const resultat: Partial<Record<ChampEscalier, string>> = {};

    for (const champ of Object.keys(BORNES) as ChampEscalier[]) {
        const brut = valeurs[champ].trim();

        if (brut === '') {
            continue;
        }

        const nombre = nombrePositif(brut);
        const { min, max } = BORNES[champ];

        if (nombre === null || nombre < min || nombre > max) {
            resultat[champ] = `Entre ${min} et ${max} cm.`;
        }
    }

    return resultat;
});

function valeurValide(champ: ChampEscalier): number | null {
    return erreurs.value[champ] ? null : nombrePositif(valeurs[champ]);
}

const resultat = computed(() =>
    calculerEscalier({
        hauteur: valeurValide('hauteur') ?? Number.NaN,
        reculement: valeurValide('reculement'),
        largeur: valeurValide('largeur'),
        hauteurMarcheSouhaitee: valeurValide('hauteurMarcheSouhaitee'),
        epaisseurMarche: valeurValide('epaisseurMarche'),
        tremie: valeurValide('tremie'),
        epaisseurPlancher: valeurValide('epaisseurPlancher'),
    }),
);

const hauteur = computed(() => valeurValide('hauteur') ?? 0);

const profil = computed(() =>
    resultat.value
        ? construireProfil(
              resultat.value,
              hauteur.value,
              valeurValide('tremie'),
              valeurValide('epaisseurPlancher'),
          )
        : null,
);

const viewBox = computed(() => {
    if (!profil.value) {
        return '0 0 100 100';
    }

    const { xMin, xMax, yMin, yMax } = profil.value.cadre;

    return `${xMin} ${-yMax} ${xMax - xMin} ${yMax - yMin}`;
});

const tailleTexte = computed(() =>
    profil.value
        ? Math.max(profil.value.hauteur, profil.value.reculement) / 26
        : 10,
);

const pointsMarches = computed(
    () => profil.value?.marches.map((p) => `${p.x},${-p.y}`).join(' ') ?? '',
);

const lienPartage = computed(() => {
    const url = new URL(window.location.href);
    url.search = '';

    for (const champ of Object.keys(PARAMETRES) as ChampEscalier[]) {
        const valeur = valeurValide(champ);
        const parDefaut = (
            VALEURS_PAR_DEFAUT as Partial<Record<ChampEscalier, number>>
        )[champ];

        if (valeur !== null && valeur !== parDefaut) {
            url.searchParams.set(PARAMETRES[champ], String(valeur));
        }
    }

    return url.toString();
});

onMounted(() => {
    const parametres = new URLSearchParams(window.location.search);

    for (const champ of Object.keys(PARAMETRES) as ChampEscalier[]) {
        const valeur = parametres.get(PARAMETRES[champ]);

        if (valeur !== null && nombrePositif(valeur) !== null) {
            valeurs[champ] = valeur;

            if (champ !== 'hauteur') {
                optionsOuvertes.value = true;
            }
        }
    }
});

let compteurEnvoye = false;
let minuterie: ReturnType<typeof setTimeout> | undefined;

watch(
    resultat,
    (nouveau) => {
        if (!nouveau) {
            return;
        }

        window.history.replaceState(null, '', lienPartage.value);
        clearTimeout(minuterie);
        minuterie = setTimeout(signalerCalcul, 1500);
    },
    { flush: 'post' },
);

/** Compteur anonyme « calcul lancé », une fois par visite. */
function signalerCalcul(): void {
    const cle = `calcul-signale:${props.usageUrl}`;

    if (compteurEnvoye || sessionStorage.getItem(cle) !== null) {
        return;
    }

    compteurEnvoye = true;
    sessionStorage.setItem(cle, '1');

    fetch(props.usageUrl, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': props.csrfToken,
            Accept: 'application/json',
        },
        keepalive: true,
    }).catch(() => {
        // Le compteur est accessoire : un échec ne gêne jamais le calcul.
    });
}

async function copierResultats(): Promise<void> {
    if (!resultat.value) {
        return;
    }

    const texte = [
        ...lignesResultats(resultat.value, hauteur.value),
        '',
        lienPartage.value,
    ].join('\n');
    await copier(texte, 'Résultats copiés.');
}

async function copierLien(): Promise<void> {
    await copier(lienPartage.value, 'Lien copié : il redonne ce calcul.');
}

async function copier(texte: string, confirmation: string): Promise<void> {
    try {
        await navigator.clipboard.writeText(texte);
        messageAction.value = confirmation;
    } catch {
        messageAction.value = 'Copie impossible sur ce navigateur.';
    }
}

const pdfEnCours = ref(false);

async function telechargerPdf(): Promise<void> {
    if (!resultat.value) {
        return;
    }

    pdfEnCours.value = true;

    try {
        const { telechargerPdf: generer } = await import('./pdf');
        generer({
            resultat: resultat.value,
            hauteur: hauteur.value,
            tremie: valeurValide('tremie'),
            epaisseurPlancher: valeurValide('epaisseurPlancher'),
            alertes: resultat.value.alertes.map((a) =>
                [a.message, a.proposition].filter(Boolean).join(' '),
            ),
            nomSite: props.nomSite,
            adresse: lienPartage.value,
        });
        messageAction.value = 'PDF téléchargé.';
    } catch {
        messageAction.value = "Le PDF n'a pas pu être créé. Réessaie.";
    } finally {
        pdfEnCours.value = false;
    }
}

const champsOptions: { champ: ChampEscalier; libelle: string; aide: string }[] =
    [
        {
            champ: 'reculement',
            libelle: 'Longueur au sol disponible',
            aide: 'Laisse vide pour un giron calculé par Blondel.',
        },
        {
            champ: 'largeur',
            libelle: "Largeur de l'escalier",
            aide: '80 cm par défaut.',
        },
        {
            champ: 'hauteurMarcheSouhaitee',
            libelle: 'Hauteur de marche souhaitée',
            aide: '17 cm par défaut.',
        },
        {
            champ: 'epaisseurMarche',
            libelle: 'Épaisseur des marches',
            aide: '4 cm par défaut.',
        },
        {
            champ: 'tremie',
            libelle: 'Longueur de la trémie',
            aide: "Ouverture dans le plancher, depuis l'arrivée.",
        },
        {
            champ: 'epaisseurPlancher',
            libelle: 'Épaisseur du plancher',
            aide: "Avec la trémie, pour calculer l'échappée.",
        },
    ];

function classeVoyant(ok: boolean): string {
    return ok ? 'bg-emerald-600' : 'bg-red-600';
}
</script>

<template>
    <div class="grid gap-6 lg:grid-cols-[minmax(0,22rem)_minmax(0,1fr)]">
        <form
            class="space-y-4 rounded-xl border border-stone-200 bg-white p-4 sm:p-5"
            novalidate
            @submit.prevent
        >
            <div>
                <label
                    for="escalier-hauteur"
                    class="block text-sm font-semibold text-stone-800"
                >
                    Hauteur à monter
                    <span class="font-normal text-stone-500"
                        >(sol fini à sol fini)</span
                    >
                </label>
                <div class="mt-1 flex items-stretch">
                    <input
                        id="escalier-hauteur"
                        v-model="valeurs.hauteur"
                        type="text"
                        inputmode="decimal"
                        autocomplete="off"
                        placeholder="ex. 280"
                        class="block w-full rounded-l-lg border border-stone-300 px-3 py-3 text-lg focus:border-amber-700 focus:ring-2 focus:ring-amber-700/30 focus:outline-none"
                        :aria-invalid="erreurs.hauteur ? 'true' : undefined"
                        aria-describedby="escalier-hauteur-aide"
                    />
                    <span
                        class="grid place-items-center rounded-r-lg border border-l-0 border-stone-300 bg-stone-100 px-3 text-stone-600"
                        >cm</span
                    >
                </div>
                <p
                    id="escalier-hauteur-aide"
                    class="mt-1 text-sm"
                    :class="erreurs.hauteur ? 'text-red-700' : 'text-stone-500'"
                >
                    {{ erreurs.hauteur ?? 'Le seul champ obligatoire.' }}
                </p>
            </div>

            <button
                type="button"
                class="flex w-full items-center justify-between rounded-lg border border-stone-200 px-3 py-2 text-left text-sm font-semibold text-stone-800 hover:border-amber-700"
                :aria-expanded="optionsOuvertes"
                aria-controls="escalier-options"
                @click="optionsOuvertes = !optionsOuvertes"
            >
                Plus d'options (reculement, trémie…)
                <span aria-hidden="true">{{
                    optionsOuvertes ? '−' : '+'
                }}</span>
            </button>

            <div
                v-show="optionsOuvertes"
                id="escalier-options"
                class="space-y-4"
            >
                <div v-for="option in champsOptions" :key="option.champ">
                    <label
                        :for="`escalier-${option.champ}`"
                        class="block text-sm font-semibold text-stone-800"
                        >{{ option.libelle }}</label
                    >
                    <div class="mt-1 flex items-stretch">
                        <input
                            :id="`escalier-${option.champ}`"
                            v-model="valeurs[option.champ]"
                            type="text"
                            inputmode="decimal"
                            autocomplete="off"
                            class="block w-full rounded-l-lg border border-stone-300 px-3 py-2.5 focus:border-amber-700 focus:ring-2 focus:ring-amber-700/30 focus:outline-none"
                            :aria-invalid="
                                erreurs[option.champ] ? 'true' : undefined
                            "
                            :aria-describedby="`escalier-${option.champ}-aide`"
                        />
                        <span
                            class="grid place-items-center rounded-r-lg border border-l-0 border-stone-300 bg-stone-100 px-3 text-stone-600"
                            >cm</span
                        >
                    </div>
                    <p
                        :id="`escalier-${option.champ}-aide`"
                        class="mt-1 text-xs"
                        :class="
                            erreurs[option.champ]
                                ? 'text-red-700'
                                : 'text-stone-500'
                        "
                    >
                        {{ erreurs[option.champ] ?? option.aide }}
                    </p>
                </div>
            </div>
        </form>

        <section aria-live="polite" class="min-w-0 space-y-4">
            <div
                v-if="!resultat"
                class="rounded-xl border border-dashed border-stone-300 bg-white p-6 text-stone-600"
            >
                Saisis la hauteur à monter pour voir le nombre de marches, le
                giron et le dessin de ton escalier.
            </div>

            <template v-else>
                <dl class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                    <div
                        class="rounded-xl border border-stone-200 bg-white p-3"
                    >
                        <dt class="text-xs text-stone-500">Marches</dt>
                        <dd class="text-2xl font-bold text-stone-900">
                            {{ resultat.nombreHauteurs }}
                        </dd>
                        <dd class="text-xs text-stone-500">
                            {{ resultat.nombreGirons }} girons
                        </dd>
                    </div>
                    <div
                        class="rounded-xl border border-stone-200 bg-white p-3"
                    >
                        <dt class="text-xs text-stone-500">
                            Hauteur de marche
                        </dt>
                        <dd class="text-2xl font-bold text-stone-900">
                            {{ formater(resultat.hauteurMarche) }}
                            <span class="text-base font-normal">cm</span>
                        </dd>
                    </div>
                    <div
                        class="rounded-xl border border-stone-200 bg-white p-3"
                    >
                        <dt class="text-xs text-stone-500">Giron</dt>
                        <dd class="text-2xl font-bold text-stone-900">
                            {{ formater(resultat.giron) }}
                            <span class="text-base font-normal">cm</span>
                        </dd>
                        <dd class="text-xs text-stone-500">
                            {{
                                resultat.modeGiron === 'blondel'
                                    ? 'par Blondel'
                                    : 'par le reculement'
                            }}
                        </dd>
                    </div>
                    <div
                        class="rounded-xl border border-stone-200 bg-white p-3"
                    >
                        <dt
                            class="flex items-center gap-1.5 text-xs text-stone-500"
                        >
                            <span
                                class="inline-block size-2.5 rounded-full"
                                :class="classeVoyant(resultat.blondelOk)"
                                aria-hidden="true"
                            ></span>
                            Blondel (2h + g)
                        </dt>
                        <dd class="text-2xl font-bold text-stone-900">
                            {{ formater(resultat.blondel) }}
                            <span class="text-base font-normal">cm</span>
                        </dd>
                        <dd class="text-xs text-stone-500">
                            {{
                                resultat.blondelOk
                                    ? 'dans le repère 60 – 64'
                                    : 'hors repère 60 – 64'
                            }}
                        </dd>
                    </div>
                    <div
                        class="rounded-xl border border-stone-200 bg-white p-3"
                    >
                        <dt class="text-xs text-stone-500">Reculement</dt>
                        <dd class="text-2xl font-bold text-stone-900">
                            {{ formater(resultat.reculement, 0) }}
                            <span class="text-base font-normal">cm</span>
                        </dd>
                    </div>
                    <div
                        class="rounded-xl border border-stone-200 bg-white p-3"
                    >
                        <dt
                            class="flex items-center gap-1.5 text-xs text-stone-500"
                        >
                            <span
                                class="inline-block size-2.5 rounded-full"
                                :class="
                                    resultat.niveauAngle === 'confort'
                                        ? 'bg-emerald-600'
                                        : resultat.niveauAngle === 'raide'
                                          ? 'bg-amber-500'
                                          : 'bg-red-600'
                                "
                                aria-hidden="true"
                            ></span>
                            Pente
                        </dt>
                        <dd class="text-2xl font-bold text-stone-900">
                            {{ formater(resultat.angle) }}°
                        </dd>
                    </div>
                    <div
                        class="rounded-xl border border-stone-200 bg-white p-3"
                    >
                        <dt class="text-xs text-stone-500">
                            Longueur du limon
                        </dt>
                        <dd class="text-2xl font-bold text-stone-900">
                            {{ formater(resultat.limon, 0) }}
                            <span class="text-base font-normal">cm</span>
                        </dd>
                    </div>
                    <div
                        v-if="resultat.echappee !== null"
                        class="rounded-xl border border-stone-200 bg-white p-3"
                    >
                        <dt
                            class="flex items-center gap-1.5 text-xs text-stone-500"
                        >
                            <span
                                class="inline-block size-2.5 rounded-full"
                                :class="classeVoyant(resultat.echappeeOk)"
                                aria-hidden="true"
                            ></span>
                            Échappée
                        </dt>
                        <dd class="text-2xl font-bold text-stone-900">
                            {{ formater(resultat.echappee) }}
                            <span class="text-base font-normal">cm</span>
                        </dd>
                    </div>
                </dl>

                <ul v-if="resultat.alertes.length" class="space-y-2">
                    <li
                        v-for="alerte in resultat.alertes"
                        :key="alerte.code"
                        class="rounded-lg border p-3 text-sm"
                        :class="
                            alerte.niveau === 'danger'
                                ? 'border-red-200 bg-red-50 text-red-900'
                                : 'border-amber-200 bg-amber-50 text-amber-900'
                        "
                    >
                        {{ alerte.message }}
                        <strong
                            v-if="alerte.proposition"
                            class="mt-1 block font-semibold"
                            >{{ alerte.proposition }}</strong
                        >
                    </li>
                </ul>
                <p
                    v-else
                    class="rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-900"
                >
                    Toutes les valeurs sont dans les repères de confort
                    courants.
                </p>

                <figure class="rounded-xl border border-stone-200 bg-white p-3">
                    <svg
                        :viewBox="viewBox"
                        class="h-auto w-full"
                        role="img"
                        :aria-label="`Profil de l'escalier : ${resultat.nombreHauteurs} marches de ${formater(resultat.hauteurMarche)} cm, giron de ${formater(resultat.giron)} cm`"
                    >
                        <line
                            :x1="profil!.cadre.xMin"
                            y1="0"
                            :x2="profil!.cadre.xMax"
                            y2="0"
                            stroke="#78716c"
                            :stroke-width="tailleTexte / 6"
                        />
                        <rect
                            v-if="
                                profil!.plafond !== null &&
                                profil!.bordTremie !== null
                            "
                            :x="profil!.cadre.xMin"
                            :y="-hauteur"
                            :width="profil!.bordTremie - profil!.cadre.xMin"
                            :height="hauteur - profil!.plafond"
                            fill="#d6d3d1"
                        />
                        <polyline
                            :points="pointsMarches"
                            fill="#fef3c7"
                            stroke="#b45309"
                            :stroke-width="tailleTexte / 5"
                            stroke-linejoin="round"
                        />
                        <line
                            v-if="profil!.echappee"
                            :x1="profil!.echappee.x"
                            :y1="-profil!.echappee.yBas"
                            :x2="profil!.echappee.x"
                            :y2="-profil!.echappee.yHaut"
                            :stroke="
                                resultat.echappeeOk ? '#059669' : '#dc2626'
                            "
                            :stroke-width="tailleTexte / 6"
                            stroke-dasharray="4 3"
                        />
                        <line
                            :x1="-tailleTexte * 1.2"
                            y1="0"
                            :x2="-tailleTexte * 1.2"
                            :y2="-hauteur"
                            stroke="#44403c"
                            :stroke-width="tailleTexte / 10"
                        />
                        <text
                            :x="-tailleTexte * 1.6"
                            :y="-hauteur / 2"
                            :font-size="tailleTexte"
                            text-anchor="end"
                            fill="#1c1917"
                        >
                            {{ formater(hauteur) }}
                        </text>
                        <text
                            :x="resultat.reculement / 2"
                            :y="tailleTexte * 1.4"
                            :font-size="tailleTexte"
                            text-anchor="middle"
                            fill="#1c1917"
                        >
                            {{ formater(resultat.reculement, 0) }} cm
                        </text>
                        <text
                            :x="resultat.giron / 2"
                            :y="-resultat.hauteurMarche - tailleTexte * 0.4"
                            :font-size="tailleTexte * 0.8"
                            text-anchor="middle"
                            fill="#57534e"
                        >
                            g {{ formater(resultat.giron) }}
                        </text>
                    </svg>
                    <figcaption class="mt-2 text-xs text-stone-500">
                        Profil à l'échelle. Cotes en centimètres.
                    </figcaption>
                </figure>

                <div class="flex flex-wrap gap-2">
                    <button
                        type="button"
                        class="rounded-lg bg-amber-700 px-4 py-2.5 font-semibold text-white hover:bg-amber-800 disabled:opacity-60"
                        :disabled="pdfEnCours"
                        @click="telechargerPdf"
                    >
                        {{
                            pdfEnCours
                                ? 'Création du PDF…'
                                : 'Télécharger le PDF'
                        }}
                    </button>
                    <button
                        type="button"
                        class="rounded-lg border border-stone-300 bg-white px-4 py-2.5 font-semibold text-stone-800 hover:border-amber-700"
                        @click="copierResultats"
                    >
                        Copier les résultats
                    </button>
                    <button
                        type="button"
                        class="rounded-lg border border-stone-300 bg-white px-4 py-2.5 font-semibold text-stone-800 hover:border-amber-700"
                        @click="copierLien"
                    >
                        Copier le lien
                    </button>
                </div>
                <p class="min-h-5 text-sm text-stone-600" role="status">
                    {{ messageAction }}
                </p>
            </template>
        </section>
    </div>
</template>
