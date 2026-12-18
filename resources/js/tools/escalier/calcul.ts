/**
 * Calcul d'un escalier droit. Module pur : aucun accès au DOM, à Vue ou au
 * réseau. Toutes les longueurs sont en centimètres.
 *
 * Repères de confort courants (à faire valider selon le pays visé) :
 * - hauteur de marche entre 16 et 18 cm ;
 * - formule de Blondel (François Blondel, Cours d'architecture, 1675) :
 *   2 × hauteur + giron entre 60 et 64 cm ;
 * - échappée (hauteur libre au-dessus des marches) d'au moins 190 cm.
 */

export const REPERES = {
    hauteurMarcheMin: 16,
    hauteurMarcheMax: 18,
    hauteurMarcheIdeale: 17,
    blondelMin: 60,
    blondelMax: 64,
    blondelCible: 63,
    echappeeMin: 190,
    angleConfortMax: 37,
    angleRaideMax: 45,
    largeurConfortMin: 70,
} as const;

export const VALEURS_PAR_DEFAUT = {
    largeur: 80,
    hauteurMarcheSouhaitee: 17,
    epaisseurMarche: 4,
} as const;

export const BORNES = {
    hauteur: { min: 20, max: 1000 },
    reculement: { min: 20, max: 3000 },
    largeur: { min: 30, max: 400 },
    hauteurMarcheSouhaitee: { min: 10, max: 30 },
    epaisseurMarche: { min: 1, max: 20 },
    tremie: { min: 10, max: 3000 },
    epaisseurPlancher: { min: 1, max: 100 },
} as const;

export type ChampEscalier = keyof typeof BORNES;

export interface EntreesEscalier {
    /** Hauteur à monter, sol fini à sol fini (obligatoire). */
    hauteur: number;
    /** Longueur au sol disponible. Sans elle, le giron vient de Blondel. */
    reculement?: number | null;
    largeur?: number | null;
    hauteurMarcheSouhaitee?: number | null;
    epaisseurMarche?: number | null;
    /** Longueur de la trémie, mesurée depuis le palier d'arrivée. */
    tremie?: number | null;
    epaisseurPlancher?: number | null;
}

export type NiveauAlerte = 'attention' | 'danger';

export interface AlerteEscalier {
    code: 'hauteur' | 'blondel' | 'giron' | 'angle' | 'echappee' | 'largeur';
    niveau: NiveauAlerte;
    message: string;
    proposition: string | null;
}

export interface ResultatEscalier {
    nombreHauteurs: number;
    nombreGirons: number;
    hauteurMarche: number;
    giron: number;
    modeGiron: 'blondel' | 'reculement';
    blondel: number;
    blondelOk: boolean;
    reculement: number;
    angle: number;
    niveauAngle: 'confort' | 'raide' | 'tres-raide';
    limon: number;
    largeur: number;
    epaisseurMarche: number;
    echappee: number | null;
    echappeeOk: boolean;
    alertes: AlerteEscalier[];
}

/** Nombre valide et strictement positif, sinon null. */
export function nombrePositif(valeur: unknown): number | null {
    const nombre =
        typeof valeur === 'string'
            ? Number(valeur.replace(',', '.'))
            : Number(valeur);

    return Number.isFinite(nombre) && nombre > 0 ? nombre : null;
}

/** Formate un nombre à la française, au millimètre près par défaut. */
export function formater(valeur: number, decimales = 1): string {
    return valeur.toLocaleString('fr-FR', {
        minimumFractionDigits: 0,
        maximumFractionDigits: decimales,
    });
}

export function calculerEscalier(
    entrees: EntreesEscalier,
): ResultatEscalier | null {
    const hauteur = nombrePositif(entrees.hauteur);

    if (hauteur === null) {
        return null;
    }

    const largeur =
        nombrePositif(entrees.largeur) ?? VALEURS_PAR_DEFAUT.largeur;
    const hauteurSouhaitee =
        nombrePositif(entrees.hauteurMarcheSouhaitee) ??
        VALEURS_PAR_DEFAUT.hauteurMarcheSouhaitee;
    const epaisseurMarche =
        nombrePositif(entrees.epaisseurMarche) ??
        VALEURS_PAR_DEFAUT.epaisseurMarche;
    const reculementDonne = nombrePositif(entrees.reculement);

    const nombreHauteurs = Math.max(2, Math.round(hauteur / hauteurSouhaitee));
    const nombreGirons = nombreHauteurs - 1;
    const hauteurMarche = hauteur / nombreHauteurs;

    const modeGiron = reculementDonne === null ? 'blondel' : 'reculement';
    const giron =
        reculementDonne === null
            ? REPERES.blondelCible - 2 * hauteurMarche
            : reculementDonne / nombreGirons;
    const reculement = giron * nombreGirons;
    const blondel = 2 * hauteurMarche + giron;
    const blondelOk =
        blondel >= REPERES.blondelMin && blondel <= REPERES.blondelMax;
    const angle = (Math.atan(hauteurMarche / giron) * 180) / Math.PI;
    const niveauAngle =
        angle <= REPERES.angleConfortMax
            ? 'confort'
            : angle <= REPERES.angleRaideMax
              ? 'raide'
              : 'tres-raide';
    const limon = Math.hypot(reculement, hauteur);

    const echappee = calculerEchappee(
        hauteur,
        hauteurMarche,
        giron,
        reculement,
        entrees,
    );
    const echappeeOk = echappee === null || echappee >= REPERES.echappeeMin;

    const resultat: ResultatEscalier = {
        nombreHauteurs,
        nombreGirons,
        hauteurMarche,
        giron,
        modeGiron,
        blondel,
        blondelOk,
        reculement,
        angle,
        niveauAngle,
        limon,
        largeur,
        epaisseurMarche,
        echappee,
        echappeeOk,
        alertes: [],
    };

    resultat.alertes = construireAlertes(resultat, hauteur, entrees);

    return resultat;
}

/**
 * Hauteur libre, à l'aplomb du nez de marche situé sous le bord de la trémie.
 * Null quand la trémie couvre tout l'escalier ou qu'elle n'est pas renseignée.
 */
function calculerEchappee(
    hauteur: number,
    hauteurMarche: number,
    giron: number,
    reculement: number,
    entrees: EntreesEscalier,
): number | null {
    const tremie = nombrePositif(entrees.tremie);
    const epaisseurPlancher = nombrePositif(entrees.epaisseurPlancher);

    if (tremie === null || epaisseurPlancher === null || tremie >= reculement) {
        return null;
    }

    const distanceBord = reculement - tremie;
    const hauteurNez = hauteurMarche + (distanceBord * hauteurMarche) / giron;

    return hauteur - epaisseurPlancher - hauteurNez;
}

function construireAlertes(
    r: ResultatEscalier,
    hauteur: number,
    entrees: EntreesEscalier,
): AlerteEscalier[] {
    const alertes: AlerteEscalier[] = [];

    if (
        r.hauteurMarche < REPERES.hauteurMarcheMin ||
        r.hauteurMarche > REPERES.hauteurMarcheMax
    ) {
        alertes.push({
            code: 'hauteur',
            niveau: 'danger',
            message: `Une marche de ${formater(r.hauteurMarche)} cm sort du repère de confort (${REPERES.hauteurMarcheMin} à ${REPERES.hauteurMarcheMax} cm).`,
            proposition: proposerNombreDeMarches(hauteur),
        });
    }

    if (!r.blondelOk) {
        const gironIdeal = REPERES.blondelCible - 2 * r.hauteurMarche;
        const reculementIdeal = gironIdeal * r.nombreGirons;

        alertes.push({
            code: 'blondel',
            niveau: 'danger',
            message: `2 × hauteur + giron = ${formater(r.blondel)} cm : hors du repère de Blondel (${REPERES.blondelMin} à ${REPERES.blondelMax} cm), l'escalier sera fatigant.`,
            proposition:
                r.modeGiron === 'reculement'
                    ? `Prévois environ ${formater(reculementIdeal, 0)} cm de reculement (giron de ${formater(gironIdeal)} cm).`
                    : null,
        });
    }

    if (r.niveauAngle !== 'confort') {
        alertes.push({
            code: 'angle',
            niveau: r.niveauAngle === 'tres-raide' ? 'danger' : 'attention',
            message:
                r.niveauAngle === 'tres-raide'
                    ? `Pente de ${formater(r.angle)}° : plus proche d'une échelle de meunier que d'un escalier.`
                    : `Pente de ${formater(r.angle)}° : escalier raide, acceptable pour un accès peu utilisé.`,
            proposition: null,
        });
    }

    if (r.echappee !== null && !r.echappeeOk) {
        const tremie = nombrePositif(entrees.tremie) ?? 0;
        const epaisseurPlancher = nombrePositif(entrees.epaisseurPlancher) ?? 0;
        const tremieNecessaire =
            r.reculement -
            ((hauteur -
                epaisseurPlancher -
                r.hauteurMarche -
                REPERES.echappeeMin) *
                r.giron) /
                r.hauteurMarche;

        alertes.push({
            code: 'echappee',
            niveau: 'danger',
            message: `Échappée de ${formater(r.echappee)} cm : on risque de se cogner la tête (repère : ${REPERES.echappeeMin} cm au moins).`,
            proposition:
                tremieNecessaire > tremie
                    ? `Allonge la trémie à environ ${formater(Math.ceil(tremieNecessaire), 0)} cm.`
                    : null,
        });
    }

    if (r.largeur < REPERES.largeurConfortMin) {
        alertes.push({
            code: 'largeur',
            niveau: 'attention',
            message: `Largeur de ${formater(r.largeur)} cm : passage étroit, difficile pour porter un meuble.`,
            proposition: `Vise ${REPERES.largeurConfortMin} cm au moins, 80 cm pour un escalier principal.`,
        });
    }

    return alertes;
}

/**
 * Nombre de marches qui ramène la hauteur dans le repère, au plus près de la
 * hauteur idéale. Null si aucune ne convient (hauteur trop petite).
 */
function proposerNombreDeMarches(hauteur: number): string | null {
    const minimum = Math.max(2, Math.ceil(hauteur / REPERES.hauteurMarcheMax));
    const maximum = Math.floor(hauteur / REPERES.hauteurMarcheMin);
    let meilleur: number | null = null;

    for (let n = minimum; n <= maximum; n++) {
        if (
            meilleur === null ||
            Math.abs(hauteur / n - REPERES.hauteurMarcheIdeale) <
                Math.abs(hauteur / meilleur - REPERES.hauteurMarcheIdeale)
        ) {
            meilleur = n;
        }
    }

    if (meilleur === null) {
        return null;
    }

    return `Avec ${meilleur} marches, chaque marche fait ${formater(hauteur / meilleur)} cm.`;
}
