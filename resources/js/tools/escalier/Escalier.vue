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
    return ok ? 'bg-accent' : 'bg-alert';
}
</script>

<template>
    <div
        class="rounded-panel border-rule shadow-panel grid overflow-hidden border bg-white lg:grid-cols-[minmax(0,22rem)_minmax(0,1fr)]"
    >
        <form
            class="bg-surface border-rule space-y-5 border-b p-[1.125rem] sm:p-7 lg:border-r lg:border-b-0"
            novalidate
            @submit.prevent
        >
            <h2 class="title-sm">Tes mesures</h2>
            <div>
                <label
                    for="escalier-hauteur"
                    class="text-ink block font-semibold"
                >
                    Hauteur à monter
                    <span class="font-normal text-muted"
                        >(sol fini à sol fini)</span
                    >
                </label>
                <div class="mt-1.5 flex items-stretch">
                    <input
                        id="escalier-hauteur"
                        v-model="valeurs.hauteur"
                        type="text"
                        inputmode="decimal"
                        autocomplete="off"
                        placeholder="ex. 280"
                        class="rounded-l-tool border-field text-ink relative block min-h-14 w-full min-w-0 border bg-white px-3.5 text-2xl font-semibold tabular-nums placeholder:font-normal placeholder:text-muted focus:outline-none focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-accent"
                        :aria-invalid="erreurs.hauteur ? 'true' : undefined"
                        aria-describedby="escalier-hauteur-aide"
                    />
                    <span
                        class="rounded-r-tool border-field grid place-items-center border border-l-0 bg-white px-3.5 text-muted"
                        >cm</span
                    >
                </div>
                <p
                    id="escalier-hauteur-aide"
                    class="mt-1.5 text-sm"
                    :class="
                        erreurs.hauteur
                            ? 'text-alert font-semibold'
                            : 'text-muted'
                    "
                >
                    {{ erreurs.hauteur ?? 'Le seul champ obligatoire.' }}
                </p>
            </div>

            <button
                type="button"
                class="border-rule text-ink flex min-h-12 w-full cursor-pointer items-center justify-between gap-3 border-t pt-3 text-left font-semibold hover:text-accent"
                :aria-expanded="optionsOuvertes"
                aria-controls="escalier-options"
                @click="optionsOuvertes = !optionsOuvertes"
            >
                Plus d'options (reculement, trémie…)
                <span
                    aria-hidden="true"
                    class="text-2xl leading-none font-normal text-accent"
                    >{{ optionsOuvertes ? '−' : '+' }}</span
                >
            </button>

            <div
                v-show="optionsOuvertes"
                id="escalier-options"
                class="space-y-4"
            >
                <div v-for="option in champsOptions" :key="option.champ">
                    <label
                        :for="`escalier-${option.champ}`"
                        class="text-ink block font-semibold"
                        >{{ option.libelle }}</label
                    >
                    <div class="mt-1.5 flex items-stretch">
                        <input
                            :id="`escalier-${option.champ}`"
                            v-model="valeurs[option.champ]"
                            type="text"
                            inputmode="decimal"
                            autocomplete="off"
                            class="rounded-l-tool border-field text-ink relative block min-h-12 w-full min-w-0 border bg-white px-3.5 text-lg tabular-nums focus:outline-none focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-accent"
                            :aria-invalid="
                                erreurs[option.champ] ? 'true' : undefined
                            "
                            :aria-describedby="`escalier-${option.champ}-aide`"
                        />
                        <span
                            class="rounded-r-tool border-field grid place-items-center border border-l-0 bg-white px-3.5 text-muted"
                            >cm</span
                        >
                    </div>
                    <p
                        :id="`escalier-${option.champ}-aide`"
                        class="mt-1 text-sm"
                        :class="
                            erreurs[option.champ]
                                ? 'text-alert font-semibold'
                                : 'text-muted'
                        "
                    >
                        {{ erreurs[option.champ] ?? option.aide }}
                    </p>
                </div>
            </div>
        </form>

        <section
            aria-live="polite"
            class="min-w-0 space-y-5 p-[1.125rem] sm:p-7"
        >
            <h2 class="title-sm">Résultat</h2>

            <div
                v-if="!resultat"
                class="rounded-tool bg-surface grid min-h-64 place-items-center p-6 text-center"
            >
                <p class="max-w-sm text-muted">
                    Saisis la hauteur à monter pour voir le nombre de marches,
                    le giron et le dessin de ton escalier.
                </p>
            </div>

            <template v-else>
                <dl
                    class="border-rule grid grid-cols-2 gap-x-6 border-t sm:grid-cols-3"
                >
                    <div class="border-rule border-b py-3.5">
                        <dt class="text-[0.9375rem] text-muted">Marches</dt>
                        <dd
                            class="font-display text-[2.125rem] leading-tight font-semibold text-accent tabular-nums"
                        >
                            {{ resultat.nombreHauteurs }}
                        </dd>
                        <dd class="text-sm text-muted">
                            {{ resultat.nombreGirons }} girons
                        </dd>
                    </div>
                    <div class="border-rule border-b py-3.5">
                        <dt class="text-[0.9375rem] text-muted">
                            Hauteur de marche
                        </dt>
                        <dd
                            class="font-display text-[2.125rem] leading-tight font-semibold text-accent tabular-nums"
                        >
                            {{ formater(resultat.hauteurMarche) }}
                            <span
                                class="font-sans text-base font-normal text-muted"
                                >cm</span
                            >
                        </dd>
                    </div>
                    <div class="border-rule border-b py-3.5">
                        <dt class="text-[0.9375rem] text-muted">Giron</dt>
                        <dd
                            class="font-display text-[2.125rem] leading-tight font-semibold text-accent tabular-nums"
                        >
                            {{ formater(resultat.giron) }}
                            <span
                                class="font-sans text-base font-normal text-muted"
                                >cm</span
                            >
                        </dd>
                        <dd class="text-sm text-muted">
                            {{
                                resultat.modeGiron === 'blondel'
                                    ? 'par Blondel'
                                    : 'par le reculement'
                            }}
                        </dd>
                    </div>
                    <div class="border-rule border-b py-3.5">
                        <dt
                            class="flex items-center gap-1.5 text-[0.9375rem] text-muted"
                        >
                            <span
                                class="inline-block size-2.5 rounded-full"
                                :class="classeVoyant(resultat.blondelOk)"
                                aria-hidden="true"
                            ></span>
                            Blondel (2h + g)
                        </dt>
                        <dd
                            class="text-ink font-display text-2xl font-semibold tabular-nums"
                        >
                            {{ formater(resultat.blondel) }}
                            <span
                                class="font-sans text-base font-normal text-muted"
                                >cm</span
                            >
                        </dd>
                        <dd class="text-sm text-muted">
                            {{
                                resultat.blondelOk
                                    ? 'dans le repère 60 – 64'
                                    : 'hors repère 60 – 64'
                            }}
                        </dd>
                    </div>
                    <div class="border-rule border-b py-3.5">
                        <dt class="text-[0.9375rem] text-muted">Reculement</dt>
                        <dd
                            class="text-ink font-display text-2xl font-semibold tabular-nums"
                        >
                            {{ formater(resultat.reculement, 0) }}
                            <span
                                class="font-sans text-base font-normal text-muted"
                                >cm</span
                            >
                        </dd>
                    </div>
                    <div class="border-rule border-b py-3.5">
                        <dt
                            class="flex items-center gap-1.5 text-[0.9375rem] text-muted"
                        >
                            <span
                                class="inline-block size-2.5 rounded-full"
                                :class="
                                    resultat.niveauAngle === 'confort'
                                        ? 'bg-accent'
                                        : resultat.niveauAngle === 'raide'
                                          ? 'bg-warn'
                                          : 'bg-alert'
                                "
                                aria-hidden="true"
                            ></span>
                            Pente
                        </dt>
                        <dd
                            class="text-ink font-display text-2xl font-semibold tabular-nums"
                        >
                            {{ formater(resultat.angle) }}°
                        </dd>
                    </div>
                    <div class="border-rule border-b py-3.5">
                        <dt class="text-[0.9375rem] text-muted">
                            Longueur du limon
                        </dt>
                        <dd
                            class="text-ink font-display text-2xl font-semibold tabular-nums"
                        >
                            {{ formater(resultat.limon, 0) }}
                            <span
                                class="font-sans text-base font-normal text-muted"
                                >cm</span
                            >
                        </dd>
                    </div>
                    <div
                        v-if="resultat.echappee !== null"
                        class="border-rule border-b py-3.5"
                    >
                        <dt
                            class="flex items-center gap-1.5 text-[0.9375rem] text-muted"
                        >
                            <span
                                class="inline-block size-2.5 rounded-full"
                                :class="classeVoyant(resultat.echappeeOk)"
                                aria-hidden="true"
                            ></span>
                            Échappée
                        </dt>
                        <dd
                            class="text-ink font-display text-2xl font-semibold tabular-nums"
                        >
                            {{ formater(resultat.echappee) }}
                            <span
                                class="font-sans text-base font-normal text-muted"
                                >cm</span
                            >
                        </dd>
                    </div>
                </dl>

                <ul v-if="resultat.alertes.length" class="space-y-2">
                    <li
                        v-for="alerte in resultat.alertes"
                        :key="alerte.code"
                        class="rounded-tool border-l-[3px] p-3.5 text-[0.9375rem]"
                        :class="
                            alerte.niveau === 'danger'
                                ? 'border-alert bg-alert-soft text-ink'
                                : 'border-warn bg-warn-soft text-ink'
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
                    class="rounded-tool bg-accent-soft text-ink border-l-[3px] border-accent p-3.5 text-[0.9375rem]"
                >
                    Toutes les valeurs sont dans les repères de confort
                    courants.
                </p>

                <figure class="rounded-tool bg-surface p-3 sm:p-4">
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
                            class="stroke-field"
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
                            class="fill-rule"
                        />
                        <polyline
                            :points="pointsMarches"
                            class="fill-accent-soft stroke-accent"
                            :stroke-width="tailleTexte / 5"
                            stroke-linejoin="round"
                        />
                        <line
                            v-if="profil!.echappee"
                            :x1="profil!.echappee.x"
                            :y1="-profil!.echappee.yBas"
                            :x2="profil!.echappee.x"
                            :y2="-profil!.echappee.yHaut"
                            :class="
                                resultat.echappeeOk
                                    ? 'stroke-ink'
                                    : 'stroke-alert'
                            "
                            :stroke-width="tailleTexte / 6"
                            stroke-dasharray="4 3"
                        />
                        <line
                            :x1="-tailleTexte * 1.2"
                            y1="0"
                            :x2="-tailleTexte * 1.2"
                            :y2="-hauteur"
                            class="stroke-muted"
                            :stroke-width="tailleTexte / 10"
                        />
                        <text
                            :x="-tailleTexte * 1.6"
                            :y="-hauteur / 2"
                            :font-size="tailleTexte"
                            text-anchor="end"
                            class="fill-ink"
                        >
                            {{ formater(hauteur) }}
                        </text>
                        <text
                            :x="resultat.reculement / 2"
                            :y="tailleTexte * 1.4"
                            :font-size="tailleTexte"
                            text-anchor="middle"
                            class="fill-ink"
                        >
                            {{ formater(resultat.reculement, 0) }} cm
                        </text>
                        <text
                            :x="resultat.giron / 2"
                            :y="-resultat.hauteurMarche - tailleTexte * 0.4"
                            :font-size="tailleTexte * 0.8"
                            text-anchor="middle"
                            class="fill-muted"
                        >
                            g {{ formater(resultat.giron) }}
                        </text>
                    </svg>
                    <figcaption class="mt-2 text-sm text-muted">
                        Profil à l'échelle. Cotes en centimètres.
                    </figcaption>
                </figure>

                <div class="flex flex-wrap gap-2">
                    <button
                        type="button"
                        class="btn-primary min-h-12 disabled:cursor-wait disabled:opacity-60"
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
                        class="btn-outline min-h-12"
                        @click="copierResultats"
                    >
                        Copier les résultats
                    </button>
                    <button
                        type="button"
                        class="btn-outline min-h-12"
                        @click="copierLien"
                    >
                        Copier le lien
                    </button>
                </div>
                <p class="min-h-5 text-sm text-muted" role="status">
                    {{ messageAction }}
                </p>
            </template>
        </section>
    </div>
</template>
